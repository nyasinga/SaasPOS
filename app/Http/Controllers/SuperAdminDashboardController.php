<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\landlord\Tenant;
use App\Models\landlord\Package;
use App\Models\landlord\TenantPayment;
use DB;
use Cache;

class SuperAdminDashboardController extends Controller
{
    public function dashboard()
    {
        // Initialize with default stats
        $stats = [
            'subscription_value' => 0,
            'received_amount' => 0,
            'total_clients' => 0,
            'active_clients' => 0,
            'total_packages' => 0,
        ];

        try {
            // Check if landlord database connection is available
            DB::connection('landlord')->getPdo();
            
            // Get subscription value (sum of all package prices for active tenants)
            $tenants = Tenant::with('package')->get();
            $subscriptionValue = $tenants->sum(function($tenant) {
                return $tenant->package ? $tenant->package->price : 0;
            });

            // Get received amount (sum of all successful payments)
            $receivedAmount = TenantPayment::where('status', 'success')
                ->sum('amount');

            // Get total clients (tenants)
            $totalClients = Tenant::count();
            $activeClients = Tenant::where(function($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>', now());
            })->count();

            // Get total packages
            $totalPackages = Package::count();

            $stats = [
                'subscription_value' => $subscriptionValue,
                'received_amount' => $receivedAmount,
                'total_clients' => $totalClients,
                'active_clients' => $activeClients,
                'total_packages' => $totalPackages,
            ];
        } catch (\Exception $e) {
            // If landlord database doesn't exist yet or tables don't exist, show empty stats
            // Log error for debugging if needed
            // \Log::error('SuperAdmin Dashboard Error: ' . $e->getMessage());
        }

        return view('landlord.dashboard', compact('stats'));
    }
}

