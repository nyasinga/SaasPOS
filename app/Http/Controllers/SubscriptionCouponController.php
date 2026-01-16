<?php

namespace App\Http\Controllers;

use App\Models\landlord\SubscriptionCoupon;
use App\Models\landlord\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionCouponController extends Controller
{
    /**
     * Display a listing of coupons.
     */
    public function index(Request $request)
    {
        try {
            $query = SubscriptionCoupon::latest();

            // Filter by status
            if ($request->filled('status')) {
                if ($request->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', false);
                }
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            }

            $coupons = $query->paginate(20);
            $packages = Package::where('is_active', true)->get();
        } catch (\Exception $e) {
            $coupons = collect();
            $packages = collect();
        }

        return view('landlord.coupons.index', compact('coupons', 'packages'));
    }

    /**
     * Show the form for creating a new coupon.
     */
    public function create()
    {
        try {
            $packages = Package::where('is_active', true)->get();
        } catch (\Exception $e) {
            $packages = collect();
        }
        return view('landlord.coupons.create', compact('packages'));
    }

    /**
     * Store a newly created coupon.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:landlord.subscription_coupons,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
            'applicable_packages' => 'nullable|array',
        ]);

        try {
            $data = $request->all();
            $data['code'] = strtoupper($data['code']);
            $data['is_active'] = $request->has('is_active') ? true : false;
            
            SubscriptionCoupon::create($data);

            return redirect()->route('superadmin.coupons.index')
                ->with('message', __('Coupon created successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to create coupon: ') . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified coupon.
     */
    public function edit($id)
    {
        $coupon = SubscriptionCoupon::findOrFail($id);
        try {
            $packages = Package::where('is_active', true)->get();
        } catch (\Exception $e) {
            $packages = collect();
        }
        return view('landlord.coupons.edit', compact('coupon', 'packages'));
    }

    /**
     * Update the specified coupon.
     */
    public function update(Request $request, $id)
    {
        $coupon = SubscriptionCoupon::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:255|unique:landlord.subscription_coupons,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
            'applicable_packages' => 'nullable|array',
        ]);

        try {
            $data = $request->all();
            $data['code'] = strtoupper($data['code']);
            $data['is_active'] = $request->has('is_active') ? true : false;
            
            $coupon->update($data);

            return redirect()->route('superadmin.coupons.index')
                ->with('message', __('Coupon updated successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to update coupon: ') . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified coupon.
     */
    public function destroy($id)
    {
        try {
            $coupon = SubscriptionCoupon::findOrFail($id);
            $coupon->delete();
            
            return redirect()->route('superadmin.coupons.index')
                ->with('message', __('Coupon deleted successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('Failed to delete coupon: ') . $e->getMessage());
        }
    }
}

