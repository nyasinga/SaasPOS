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
                        {{__('db.All Packages')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.Manage subscription packages')}}
                    </p>
                </div>
                <div>
                    <a href="{{route('superadmin.packages.create')}}" 
                       class="btn btn-primary" 
                       style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                        <i class="dripicons-plus mr-2"></i>{{__('db.Add Package')}}
                    </a>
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
                        <i class="dripicons-view-stack mr-2" style="color: #7c5cc4;"></i>{{__('db.Packages List')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="margin-bottom: 0;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.ID')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Name')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Description')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Price')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Status')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Created At')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($packages as $package)
                                <tr style="border-bottom: 1px solid #e9ecef; transition: background 0.2s;">
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #7c5cc4;">{{$package->id}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <div style="font-weight: 500; color: #2c3e50;">{{$package->name}}</div>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">{{Str::limit($package->description ?? '-', 50)}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #28a745;">${{number_format($package->price, 2)}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($package->is_active)
                                            <span class="badge badge-success" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Active')}}</span>
                                        @else
                                            <span class="badge badge-secondary" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Inactive')}}</span>
                                        @endif
                                        @if($package->is_free_trial)
                                            <span class="badge badge-info ml-2" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Free Trial')}}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">{{$package->created_at->format('M d, Y')}}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center" style="padding: 40px 15px;">
                                        <div style="color: #6c757d;">
                                            <i class="dripicons-view-stack" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                                            <div style="font-size: 16px; font-weight: 500;">{{__('db.No packages found')}}</div>
                                            <div style="font-size: 14px; margin-top: 5px;">{{__('db.Start by adding your first package')}}</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<style>
/* Table row hover effect */
.table tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
@endpush

