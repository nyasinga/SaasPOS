@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 mt-4">
                <div class="brand-text">
                    <h3 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Edit Client')}}</h3>
                </div>
                <div>
                    <a href="{{route('superadmin.tenants.show', $tenant->id)}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                        <i class="dripicons-arrow-left mr-2"></i>{{__('db.Back')}}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body" style="padding: 30px;">
                    <p class="text-muted mb-4"><small>{{__('db.The field labels marked with * are required input fields.')}}</small></p>
                    
                    @if(session('error'))
                        <div class="alert alert-danger" style="border-radius: 8px;">{{session('error')}}</div>
                    @endif

                    <form action="{{route('superadmin.tenants.update', $tenant->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="package_id" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Package')}}</label>
                                    <select class="form-control @error('package_id') is-invalid @enderror" 
                                            id="package_id" name="package_id"
                                            style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                        <option value="">{{__('db.Select Package')}}</option>
                                        @foreach($packages as $package)
                                            <option value="{{$package->id}}" {{old('package_id', $tenant->package_id) == $package->id ? 'selected' : ''}}>
                                                {{$package->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('package_id')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="company_name" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Company Name')}}</label>
                                    <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                           id="company_name" name="company_name" value="{{old('company_name', $tenant->company_name)}}" 
                                           placeholder="{{__('db.company name...')}}"
                                           style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    @error('company_name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Email')}}</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{old('email', $tenant->email)}}" 
                                           placeholder="{{__('db.email...')}}"
                                           style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    @error('email')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px; display: block;">{{__('db.Subscription Type')}}</label>
                                    <select class="form-control @error('subscription_type') is-invalid @enderror" 
                                            id="subscription_type" name="subscription_type"
                                            style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                        <option value="monthly" {{old('subscription_type', $tenant->subscription_type) == 'monthly' ? 'selected' : ''}}>{{__('db.Monthly')}}</option>
                                        <option value="yearly" {{old('subscription_type', $tenant->subscription_type) == 'yearly' ? 'selected' : ''}}>{{__('db.Yearly')}}</option>
                                        <option value="lifetime" {{old('subscription_type', $tenant->subscription_type) == 'lifetime' ? 'selected' : ''}}>{{__('db.Lifetime')}}</option>
                                    </select>
                                    @error('subscription_type')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone_number" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Phone Number')}}</label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                           id="phone_number" name="phone_number" value="{{old('phone_number', $tenant->phone_number)}}" 
                                           placeholder="{{__('db.contact number...')}}"
                                           style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="expiry_date" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Expiry Date')}}</label>
                                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" name="expiry_date" 
                                           value="{{old('expiry_date', $tenant->expiry_date ? $tenant->expiry_date->format('Y-m-d') : '')}}" 
                                           style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    <small class="form-text text-muted mt-2" style="font-size: 12px;">
                                        <i class="dripicons-information mr-1"></i>{{__('db.Leave empty for lifetime subscription')}}
                                    </small>
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{route('superadmin.tenants.show', $tenant->id)}}" 
                                       class="btn btn-secondary" 
                                       style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                                        {{__('db.Cancel')}}
                                    </a>
                                    <button type="submit" 
                                            class="btn btn-primary" 
                                            style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                                        <i class="dripicons-checkmark mr-2"></i>{{__('db.Update')}}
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

@push('js')
<style>
/* Form input focus styles */
.form-control:focus {
    border-color: #7c5cc4 !important;
    box-shadow: 0 0 0 0.2rem rgba(124, 92, 196, 0.25) !important;
}
</style>
@endpush

