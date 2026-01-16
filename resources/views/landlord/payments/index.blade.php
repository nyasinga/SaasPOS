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
                        {{__('db.Payments')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.View and manage tenant payments')}}
                    </p>
                </div>
                <div>
                    <a href="{{route('superadmin.payments.create')}}" 
                       class="btn btn-primary" 
                       style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                        <i class="dripicons-plus mr-2"></i>{{__('db.Add Payment')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body" style="padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">{{__('db.Total Revenue')}}</h6>
                            <h3 style="font-weight: 700; margin: 0;">${{number_format($stats['total_amount'], 2)}}</h3>
                        </div>
                        <i class="dripicons-wallet" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <div class="card-body" style="padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">{{__('db.Completed')}}</h6>
                            <h3 style="font-weight: 700; margin: 0;">{{$stats['total_payments']}}</h3>
                        </div>
                        <i class="dripicons-checkmark" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <div class="card-body" style="padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">{{__('db.Pending')}}</h6>
                            <h3 style="font-weight: 700; margin: 0;">{{$stats['pending_payments']}}</h3>
                        </div>
                        <i class="dripicons-clockwise" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                <div class="card-body" style="padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">{{__('db.Failed')}}</h6>
                            <h3 style="font-weight: 700; margin: 0;">{{$stats['failed_payments']}}</h3>
                        </div>
                        <i class="dripicons-cross" style="font-size: 36px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body" style="padding: 20px;">
                    <form method="GET" action="{{route('superadmin.payments.index')}}" class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Search')}}</label>
                                <input type="text" name="search" class="form-control" value="{{request('search')}}" placeholder="{{__('db.Transaction ID or Tenant')}}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Tenant')}}</label>
                                <select name="tenant_id" class="form-control">
                                    <option value="">{{__('db.All Tenants')}}</option>
                                    @foreach($tenants as $tenant)
                                        <option value="{{$tenant->id}}" {{request('tenant_id') == $tenant->id ? 'selected' : ''}}>
                                            {{$tenant->company_name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Status')}}</label>
                                <select name="status" class="form-control">
                                    <option value="">{{__('db.All Status')}}</option>
                                    <option value="pending" {{request('status') == 'pending' ? 'selected' : ''}}>{{__('db.Pending')}}</option>
                                    <option value="completed" {{request('status') == 'completed' ? 'selected' : ''}}>{{__('db.Completed')}}</option>
                                    <option value="failed" {{request('status') == 'failed' ? 'selected' : ''}}>{{__('db.Failed')}}</option>
                                    <option value="refunded" {{request('status') == 'refunded' ? 'selected' : ''}}>{{__('db.Refunded')}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Date From')}}</label>
                                <input type="date" name="date_from" class="form-control" value="{{request('date_from')}}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">{{__('db.Date To')}}</label>
                                <input type="date" name="date_to" class="form-control" value="{{request('date_to')}}">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group mb-0">
                                <label style="font-weight: 600; color: #2c3e50; font-size: 12px; margin-bottom: 5px;">&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block" style="background-color: #7c5cc4; border-color: #7c5cc4;">
                                    <i class="dripicons-search"></i>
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
                        <i class="dripicons-card mr-2" style="color: #7c5cc4;"></i>{{__('db.Payments List')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="margin-bottom: 0;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.ID')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Tenant')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Amount')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Payment Method')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Transaction ID')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Status')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Payment Date')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; text-align: center;">{{__('db.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                <tr style="border-bottom: 1px solid #e9ecef; transition: background 0.2s;">
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #7c5cc4;">#{{$payment->id}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <div style="font-weight: 500; color: #2c3e50;">{{$payment->tenant->company_name ?? '-'}}</div>
                                        <small style="color: #6c757d;">{{$payment->tenant->email ?? ''}}</small>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #28a745; font-size: 16px;">${{number_format($payment->amount, 2)}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d; text-transform: capitalize;">{{$payment->paid_by ?? '-'}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d; font-family: monospace; font-size: 12px;">{{$payment->transaction_id ?? '-'}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($payment->status == 'completed')
                                            <span class="badge badge-success" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Completed')}}</span>
                                        @elseif($payment->status == 'pending')
                                            <span class="badge badge-warning" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Pending')}}</span>
                                        @elseif($payment->status == 'failed')
                                            <span class="badge badge-danger" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Failed')}}</span>
                                        @else
                                            <span class="badge badge-secondary" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{ucfirst($payment->status)}}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">{{$payment->payment_date ? $payment->payment_date->format('M d, Y H:i') : '-'}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle; text-align: center;">
                                        <a href="{{route('superadmin.payments.show', $payment->id)}}" 
                                           class="btn btn-sm btn-info" 
                                           style="border-radius: 6px; padding: 6px 12px;"
                                           title="{{__('db.View')}}">
                                            <i class="dripicons-preview"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center" style="padding: 40px 15px;">
                                        <div style="color: #6c757d;">
                                            <i class="dripicons-card" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                                            <div style="font-size: 16px; font-weight: 500;">{{__('db.No payments found')}}</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($payments->hasPages())
                    <div class="card-footer" style="background: #f8f9fa; border-top: 2px solid #e9ecef; padding: 20px;">
                        {{$payments->links()}}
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
