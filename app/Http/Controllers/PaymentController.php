<?php

namespace App\Http\Controllers;

use App\Models\landlord\TenantPayment;
use App\Models\landlord\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request)
    {
        try {
            $query = TenantPayment::with('tenant.package')->latest();

            // Filter by tenant
            if ($request->filled('tenant_id')) {
                $query->where('tenant_id', $request->tenant_id);
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            // Search by transaction ID or tenant name
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('transaction_id', 'like', "%{$search}%")
                      ->orWhereHas('tenant', function($q) use ($search) {
                          $q->where('company_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            // Filter by date range
            if ($request->filled('date_from')) {
                $query->whereDate('payment_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('payment_date', '<=', $request->date_to);
            }

            $payments = $query->paginate(20);
            $tenants = Tenant::orderBy('company_name')->get();
            
            // Statistics
            $stats = [
                'total_amount' => TenantPayment::where('status', 'completed')->sum('amount'),
                'total_payments' => TenantPayment::where('status', 'completed')->count(),
                'pending_payments' => TenantPayment::where('status', 'pending')->count(),
                'failed_payments' => TenantPayment::where('status', 'failed')->count(),
            ];
        } catch (\Exception $e) {
            $payments = collect();
            $tenants = collect();
            $stats = [
                'total_amount' => 0,
                'total_payments' => 0,
                'pending_payments' => 0,
                'failed_payments' => 0,
            ];
        }

        return view('landlord.payments.index', compact('payments', 'tenants', 'stats'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create()
    {
        try {
            $tenants = Tenant::orderBy('company_name')->get();
        } catch (\Exception $e) {
            $tenants = collect();
        }
        return view('landlord.payments.create', compact('tenants'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $exists = \DB::connection('landlord')->table('tenants')->where('id', $value)->exists();
                    if (!$exists) {
                        $fail(__('db.The selected tenant is invalid.'));
                    }
                }
            ],
            'amount' => 'required|numeric|min:0',
            'paid_by' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed,refunded',
            'payment_date' => 'required|date',
            'subscription_period_start' => 'nullable|date',
            'subscription_period_end' => 'nullable|date|after_or_equal:subscription_period_start',
        ]);

        try {
            $paymentData = $request->all();
            $paymentData['payment_date'] = $request->payment_date ? date('Y-m-d H:i:s', strtotime($request->payment_date)) : now();
            TenantPayment::create($paymentData);

            return redirect()->route('superadmin.payments.index')
                ->with('message', __('Payment recorded successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to record payment: ') . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified payment.
     */
    public function show($id)
    {
        $payment = TenantPayment::with('tenant.package')->findOrFail($id);
        return view('landlord.payments.show', compact('payment'));
    }
}

