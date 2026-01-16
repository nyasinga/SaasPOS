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
                        {{__('db.Welcome')}} <span style="color: #7c5cc4;">{{__('db.Superadmin')}}</span>
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        <i class="dripicons-calendar mr-1"></i>{{date('l, F j, Y')}}
                    </p>
                </div>
                <div>
                    <a href="{{route('superadmin.tenants.index')}}" class="btn btn-primary" style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500;">
                        <i class="dripicons-user-group mr-2"></i>{{__('db.View All Clients')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <section class="dashboard-counts">
        <div class="container-fluid">
            <div class="row">
                <!-- Subscription Value Widget -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 25px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.25); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <div style="color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    {{__('db.Subscription Value')}}
                                </div>
                                <div style="color: #ffffff; font-size: 32px; font-weight: 700; margin-bottom: 5px;">
                                    ${{number_format($stats['subscription_value'], 2)}}
                                </div>
                            </div>
                            <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="dripicons-graph-bar" style="color: #ffffff; font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Received Amount Widget -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 12px; padding: 25px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(17, 153, 142, 0.25); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <div style="color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    {{__('db.Received Amount')}}
                                </div>
                                <div style="color: #ffffff; font-size: 32px; font-weight: 700; margin-bottom: 5px;">
                                    ${{number_format($stats['received_amount'], 2)}}
                                </div>
                            </div>
                            <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="dripicons-card" style="color: #ffffff; font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Clients Widget -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <div class="stat-card" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); border-radius: 12px; padding: 25px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(48, 207, 208, 0.25); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <div style="color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    {{__('db.Total Clients')}}
                                </div>
                                <div style="color: #ffffff; font-size: 32px; font-weight: 700; margin-bottom: 5px;">
                                    {{$stats['total_clients']}}
                                </div>
                                <div style="color: rgba(255,255,255,0.9); font-size: 12px;">
                                    <span style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px;">{{$stats['active_clients']}} {{__('db.Active')}}</span>
                                </div>
                            </div>
                            <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="dripicons-user-group" style="color: #ffffff; font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Packages Widget -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <div class="stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 12px; padding: 25px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(250, 112, 154, 0.25); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <div style="color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    {{__('db.Packages')}}
                                </div>
                                <div style="color: #ffffff; font-size: 32px; font-weight: 700; margin-bottom: 5px;">
                                    {{$stats['total_packages']}}
                                </div>
                            </div>
                            <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="dripicons-view-stack" style="color: #ffffff; font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions Section -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; border-radius: 12px 12px 0 0; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">
                        <i class="dripicons-rocket mr-2" style="color: #7c5cc4;"></i>{{__('db.Quick Actions')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{route('superadmin.tenants.index')}}" class="btn btn-light btn-block text-left" style="padding: 20px; border-radius: 10px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                <div class="d-flex align-items-center">
                                    <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="dripicons-user-group" style="color: #fff; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #2c3e50; font-size: 14px;">{{__('db.Manage Clients')}}</div>
                                        <div style="font-size: 12px; color: #6c757d;">{{__('db.View all tenants')}}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{url('superadmin/packages')}}" class="btn btn-light btn-block text-left" style="padding: 20px; border-radius: 10px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                <div class="d-flex align-items-center">
                                    <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="dripicons-view-stack" style="color: #fff; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #2c3e50; font-size: 14px;">{{__('db.Manage Packages')}}</div>
                                        <div style="font-size: 12px; color: #6c757d;">{{__('db.Create subscription plans')}}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{url('superadmin/payments')}}" class="btn btn-light btn-block text-left" style="padding: 20px; border-radius: 10px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                <div class="d-flex align-items-center">
                                    <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="dripicons-card" style="color: #fff; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #2c3e50; font-size: 14px;">{{__('db.View Payments')}}</div>
                                        <div style="font-size: 12px; color: #6c757d;">{{__('db.Payment history')}}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{url('superadmin/settings/general')}}" class="btn btn-light btn-block text-left" style="padding: 20px; border-radius: 10px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                <div class="d-flex align-items-center">
                                    <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="dripicons-gear" style="color: #fff; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #2c3e50; font-size: 14px;">{{__('db.Settings')}}</div>
                                        <div style="font-size: 12px; color: #6c757d;">{{__('db.Configure system')}}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn-light:hover {
    border-color: #7c5cc4 !important;
    background: #f8f9fa !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(124, 92, 196, 0.15);
}
</style>

@endsection
