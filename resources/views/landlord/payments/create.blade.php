@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 mt-4">
                <div>
                    <h3 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Add Payment')}}</h3>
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
        <div class="col-md-8 offset-md-2">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body" style="padding: 30px;">
                    @if(session('error'))
                        <div class="alert alert-danger" style="border-radius: 8px;">{{session('error')}}</div>
                    @endif

                    <form action="{{route('superadmin.payments.store')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Tenant')}} *</label>
                                    <select class="form-control @error('tenant_id') is-invalid @enderror" name="tenant_id" required>
                                        <option value="">{{__('db.Select Tenant')}}</option>
                                        @foreach($tenants as $tenant)
                                            <option value="{{$tenant->id}}" {{old('tenant_id') == $tenant->id ? 'selected' : ''}}>
                                                {{$tenant->company_name}} ({{$tenant->email}})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tenant_id')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Amount')}} *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="number" step="0.01" min="0" class="form-control @error('amount') is-invalid @enderror" 
                                               name="amount" value="{{old('amount')}}" required>
                                    </div>
                                    @error('amount')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Payment Method')}}</label>
                                    <select class="form-control @error('paid_by') is-invalid @enderror" name="paid_by">
                                        <option value="">{{__('db.Select Method')}}</option>
                                        <option value="stripe" {{old('paid_by') == 'stripe' ? 'selected' : ''}}>Stripe</option>
                                        <option value="paypal" {{old('paid_by') == 'paypal' ? 'selected' : ''}}>PayPal</option>
                                        <option value="razorpay" {{old('paid_by') == 'razorpay' ? 'selected' : ''}}>Razorpay</option>
                                        <option value="bank_transfer" {{old('paid_by') == 'bank_transfer' ? 'selected' : ''}}>Bank Transfer</option>
                                        <option value="cash" {{old('paid_by') == 'cash' ? 'selected' : ''}}>Cash</option>
                                        <option value="other" {{old('paid_by') == 'other' ? 'selected' : ''}}>Other</option>
                                    </select>
                                    @error('paid_by')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Transaction ID')}}</label>
                                    <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" 
                                           name="transaction_id" value="{{old('transaction_id')}}">
                                    @error('transaction_id')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Status')}} *</label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                        <option value="pending" {{old('status', 'pending') == 'pending' ? 'selected' : ''}}>{{__('db.Pending')}}</option>
                                        <option value="completed" {{old('status') == 'completed' ? 'selected' : ''}}>{{__('db.Completed')}}</option>
                                        <option value="failed" {{old('status') == 'failed' ? 'selected' : ''}}>{{__('db.Failed')}}</option>
                                        <option value="refunded" {{old('status') == 'refunded' ? 'selected' : ''}}>{{__('db.Refunded')}}</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Payment Date')}} *</label>
                                    <input type="datetime-local" class="form-control @error('payment_date') is-invalid @enderror" 
                                           name="payment_date" value="{{old('payment_date', now()->format('Y-m-d\TH:i'))}}" required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Subscription Period Start')}}</label>
                                    <input type="date" class="form-control @error('subscription_period_start') is-invalid @enderror" 
                                           name="subscription_period_start" value="{{old('subscription_period_start')}}">
                                    @error('subscription_period_start')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Subscription Period End')}}</label>
                                    <input type="date" class="form-control @error('subscription_period_end') is-invalid @enderror" 
                                           name="subscription_period_end" value="{{old('subscription_period_end')}}">
                                    @error('subscription_period_end')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{route('superadmin.payments.index')}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                                        {{__('db.Cancel')}}
                                    </a>
                                    <button type="submit" class="btn btn-primary" style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500;">
                                        <i class="dripicons-checkmark mr-2"></i>{{__('db.Submit')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

