@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="padding: 20px 0;">
                <div>
                    <h2 class="mb-1" style="font-weight: 700; color: #2c3e50; font-size: 28px;">
                        {{__('db.Payment Details')}}
                    </h2>
                </div>
                <div>
                    <a href="{{route('superadmin.payments.index')}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                        <i class="dripicons-arrow-left mr-2"></i>{{__('db.Back')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Payment Information')}}</h5>
                </div>
                <div class="card-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Payment ID')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">#{{$payment->id}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Amount')}}</label>
                            <p style="font-size: 24px; font-weight: 700; color: #28a745; margin-top: 5px;">${{number_format($payment->amount, 2)}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Tenant')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                {{$payment->tenant->company_name ?? '-'}}<br>
                                <small style="color: #6c757d;">{{$payment->tenant->email ?? ''}}</small>
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Status')}}</label>
                            <p style="margin-top: 5px;">
                                @if($payment->status == 'completed')
                                    <span class="badge badge-success" style="padding: 8px 16px; border-radius: 6px; font-weight: 500; font-size: 14px;">{{__('db.Completed')}}</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge badge-warning" style="padding: 8px 16px; border-radius: 6px; font-weight: 500; font-size: 14px;">{{__('db.Pending')}}</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge badge-danger" style="padding: 8px 16px; border-radius: 6px; font-weight: 500; font-size: 14px;">{{__('db.Failed')}}</span>
                                @else
                                    <span class="badge badge-secondary" style="padding: 8px 16px; border-radius: 6px; font-weight: 500; font-size: 14px;">{{ucfirst($payment->status)}}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Payment Method')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px; text-transform: capitalize;">{{$payment->paid_by ?? '-'}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Transaction ID')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px; font-family: monospace;">{{$payment->transaction_id ?? '-'}}</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Payment Date')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">{{$payment->payment_date ? $payment->payment_date->format('M d, Y H:i') : '-'}}</p>
                        </div>
                        @if($payment->subscription_period_start)
                        <div class="col-md-6 mb-4">
                            <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Subscription Period')}}</label>
                            <p style="font-size: 16px; color: #2c3e50; margin-top: 5px;">
                                {{$payment->subscription_period_start->format('M d, Y')}} - 
                                {{$payment->subscription_period_end ? $payment->subscription_period_end->format('M d, Y') : 'N/A'}}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e9ecef; padding: 20px;">
                    <h5 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Metadata')}}</h5>
                </div>
                <div class="card-body" style="padding: 30px;">
                    <div class="mb-3">
                        <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Created At')}}</label>
                        <p style="font-size: 14px; color: #2c3e50; margin-top: 5px;">{{$payment->created_at->format('M d, Y H:i')}}</p>
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase;">{{__('db.Updated At')}}</label>
                        <p style="font-size: 14px; color: #2c3e50; margin-top: 5px;">{{$payment->updated_at->format('M d, Y H:i')}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

