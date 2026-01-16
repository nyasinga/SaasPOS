@extends('landlord.layout.main')
@section('content')

<x-error-message key="not_permitted" />

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="padding: 20px 0;">
                <div>
                    <h2 class="mb-1" style="font-weight: 700; color: #2c3e50; font-size: 28px;">
                        {{__('db.Subscription Coupons')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.Manage subscription coupons and discounts')}}
                    </p>
                </div>
                <div>
                    <a href="{{route('superadmin.coupons.create')}}" 
                       class="btn btn-primary" 
                       style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                        <i class="dripicons-plus mr-2"></i>{{__('db.Add Coupon')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body" style="padding: 20px;">
                    <form method="GET" action="{{route('superadmin.coupons.index')}}" class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Search')}}</label>
                                <input type="text" name="search" class="form-control" value="{{request('search')}}" placeholder="{{__('db.Code or Name')}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Status')}}</label>
                                <select name="status" class="form-control">
                                    <option value="">{{__('db.All Status')}}</option>
                                    <option value="active" {{request('status') == 'active' ? 'selected' : ''}}>{{__('db.Active')}}</option>
                                    <option value="inactive" {{request('status') == 'inactive' ? 'selected' : ''}}>{{__('db.Inactive')}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block" style="background-color: #7c5cc4; border-color: #7c5cc4;">
                                    <i class="dripicons-search"></i> {{__('db.Search')}}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(40, 167, 69, 0.2);">
            <i class="dripicons-checkmark mr-2"></i>{{session('message')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2);">
            <i class="dripicons-warning mr-2"></i>{{session('error')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden;">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">
                        <i class="dripicons-ticket mr-2" style="color: #7c5cc4;"></i>{{__('db.Coupons List')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="margin-bottom: 0;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Code')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Name')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Type')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Value')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Usage')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Valid Until')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Status')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; text-align: center;">{{__('db.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($coupons as $coupon)
                                <tr style="border-bottom: 1px solid #e9ecef; transition: background 0.2s;">
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #7c5cc4; font-family: monospace;">{{$coupon->code}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <div style="font-weight: 500; color: #2c3e50;">{{$coupon->name}}</div>
                                        @if($coupon->description)
                                            <small style="color: #6c757d;">{{Str::limit($coupon->description, 30)}}</small>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span class="badge badge-info" style="padding: 4px 8px; border-radius: 4px; text-transform: capitalize;">{{$coupon->type}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($coupon->type == 'percentage')
                                            <span style="font-weight: 600; color: #2c3e50;">{{$coupon->value}}%</span>
                                        @else
                                            <span style="font-weight: 600; color: #28a745;">${{number_format($coupon->value, 2)}}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">
                                            {{$coupon->used_count}} / {{$coupon->usage_limit ?? '∞'}}
                                        </span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">
                                            @if($coupon->valid_until)
                                                {{$coupon->valid_until->format('M d, Y')}}
                                            @else
                                                {{__('db.No Expiry')}}
                                            @endif
                                        </span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($coupon->is_active)
                                            <span class="badge badge-success" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Active')}}</span>
                                        @else
                                            <span class="badge badge-secondary" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Inactive')}}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle; text-align: center;">
                                        <div class="btn-group" role="group">
                                            <a href="{{route('superadmin.coupons.edit', $coupon->id)}}" 
                                               class="btn btn-sm btn-warning" 
                                               style="border-radius: 6px; padding: 6px 12px; margin-right: 5px;"
                                               title="{{__('db.Edit')}}">
                                                <i class="dripicons-document-edit"></i>
                                            </a>
                                            <form action="{{route('superadmin.coupons.destroy', $coupon->id)}}" method="POST" style="display: inline-block;" onsubmit="return confirm('{{__('db.Are you sure you want to delete this coupon?')}}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        style="border-radius: 6px; padding: 6px 12px;"
                                                        title="{{__('db.Delete')}}">
                                                    <i class="dripicons-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center" style="padding: 40px 15px;">
                                        <div style="color: #6c757d;">
                                            <i class="dripicons-ticket" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                                            <div style="font-size: 16px; font-weight: 500;">{{__('db.No coupons found')}}</div>
                                            <div style="font-size: 14px; margin-top: 5px;">{{__('db.Start by adding your first coupon')}}</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($coupons->hasPages())
                    <div class="card-footer" style="background: #f8f9fa; border-top: 2px solid #e9ecef; padding: 20px;">
                        {{$coupons->links()}}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<style>
.table tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
@endpush
