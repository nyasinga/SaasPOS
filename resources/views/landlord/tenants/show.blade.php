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
                        {{__('db.Client Details')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.View tenant information')}}
                    </p>
                </div>
                <div>
                    <a href="{{route('superadmin.tenants.index')}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500; margin-right: 10px;">
                        <i class="dripicons-arrow-left mr-2"></i>{{__('db.Back')}}
                    </a>
                    <a href="{{route('superadmin.tenants.edit', $tenant->id)}}" class="btn btn-primary" style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500;">
                        <i class="dripicons-document-edit mr-2"></i>{{__('db.Edit')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Card -->
    <div class="row">
        <div class="col-md-8">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">
                        <i class="dripicons-user-group mr-2" style="color: #7c5cc4;"></i>{{__('db.Client Information')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Company Name')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">{{$tenant->company_name ?? '-'}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Email')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">{{$tenant->email ?? '-'}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Phone Number')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">{{$tenant->phone_number ?? '-'}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Subscription Type')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                <span class="badge badge-info" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                    {{ucfirst(str_replace('_', ' ', $tenant->subscription_type ?? '-'))}}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Package')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                @if($tenant->package)
                                    <span class="badge" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                        {{$tenant->package->name}}
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Expiry Date')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                @if($tenant->expiry_date)
                                    {{$tenant->expiry_date->format('M d, Y')}}
                                @else
                                    <span class="badge" style="background: #17a2b8; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.No Expiry')}}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Status')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                @if($tenant->isExpired())
                                    <span class="badge badge-danger" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Expired')}}</span>
                                @elseif($tenant->expiry_date)
                                    <span class="badge badge-success" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Active')}}</span>
                                @else
                                    <span class="badge" style="background: #17a2b8; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Active')}}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">
                        <i class="dripicons-clock mr-2" style="color: #7c5cc4;"></i>{{__('db.Metadata')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 30px;">
                    <div class="mb-3">
                        <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Created At')}}</label>
                        <p style="font-size: 14px; color: #2c3e50; margin-top: 5px;">{{$tenant->created_at->format('M d, Y H:i')}}</p>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">{{__('db.Updated At')}}</label>
                        <p style="font-size: 14px; color: #2c3e50; margin-top: 5px;">{{$tenant->updated_at->format('M d, Y H:i')}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

