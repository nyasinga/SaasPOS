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
                        {{__('db.Documentation')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.System documentation and guides')}}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body" style="padding: 40px;">
                    <div class="text-center mb-4">
                        <i class="dripicons-document" style="font-size: 64px; color: #7c5cc4; opacity: 0.3; margin-bottom: 20px;"></i>
                        <h4 style="color: #2c3e50; font-weight: 600; margin-bottom: 10px;">{{__('db.Documentation')}}</h4>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; height: 100%;">
                                <h5 style="color: #7c5cc4; font-weight: 600; margin-bottom: 15px;">
                                    <i class="dripicons-book mr-2"></i>{{__('db.Getting Started')}}
                                </h5>
                                <p class="text-muted">{{__('db.Learn how to get started with the SaaS platform')}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; height: 100%;">
                                <h5 style="color: #7c5cc4; font-weight: 600; margin-bottom: 15px;">
                                    <i class="dripicons-user-group mr-2"></i>{{__('db.Tenant Management')}}
                                </h5>
                                <p class="text-muted">{{__('db.Guide on managing tenants and subscriptions')}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; height: 100%;">
                                <h5 style="color: #7c5cc4; font-weight: 600; margin-bottom: 15px;">
                                    <i class="dripicons-view-stack mr-2"></i>{{__('db.Packages')}}
                                </h5>
                                <p class="text-muted">{{__('db.Information about subscription packages')}}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card" style="border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; height: 100%;">
                                <h5 style="color: #7c5cc4; font-weight: 600; margin-bottom: 15px;">
                                    <i class="dripicons-question mr-2"></i>{{__('db.FAQ')}}
                                </h5>
                                <p class="text-muted">{{__('db.Frequently asked questions and answers')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

