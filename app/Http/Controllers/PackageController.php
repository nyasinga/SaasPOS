<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\landlord\Package;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    /**
     * Display a listing of packages.
     */
    public function index()
    {
        try {
            $packages = Package::latest()->get();
        } catch (\Exception $e) {
            $packages = collect();
        }
        return view('landlord.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new package.
     */
    public function create()
    {
        return view('landlord.packages.create');
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_free_trial' => 'boolean',
            'is_active' => 'boolean',
        ]);

        try {
            Package::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'is_free_trial' => $request->has('is_free_trial') ? true : false,
                'is_active' => $request->has('is_active') ? true : false,
                'features' => $request->features ?? [],
            ]);

            return redirect()->route('superadmin.packages.index')
                ->with('message', __('Package created successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to create package: ') . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Fetch package data for SaaS tenants
     * Returns package information including number of user accounts
     */
    public function fetchData($packageId)
    {
        try {
            // Get package from landlord database
            $package = Package::find($packageId);
            
            if (!$package) {
                return response()->json([
                    'number_of_user_account' => 0
                ]);
            }
            
            // Return package data
            // Note: You may need to add a 'number_of_user_account' field to the packages table
            // or calculate it based on package features/limits
            return response()->json([
                'number_of_user_account' => $package->data['number_of_user_account'] ?? 0,
                'package' => $package
            ]);
        } catch (\Exception $e) {
            // Return default if error
            return response()->json([
                'number_of_user_account' => 0
            ]);
        }
    }
}

