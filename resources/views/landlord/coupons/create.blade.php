@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 mt-4">
                <div>
                    <h3 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Add Coupon')}}</h3>
                </div>
                <div>
                    <a href="{{route('superadmin.coupons.index')}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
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

                    <form action="{{route('superadmin.coupons.store')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Coupon Code')}} *</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                           name="code" value="{{old('code')}}" 
                                           placeholder="{{__('db.Enter coupon code')}}" required
                                           style="text-transform: uppercase;">
                                    <small class="form-text text-muted">{{__('db.Code will be converted to uppercase')}}</small>
                                    @error('code')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Name')}} *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{old('name')}}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Description')}}</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              name="description" rows="3">{{old('description')}}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Type')}} *</label>
                                    <select class="form-control @error('type') is-invalid @enderror" name="type" id="coupon_type" required>
                                        <option value="percentage" {{old('type', 'percentage') == 'percentage' ? 'selected' : ''}}>{{__('db.Percentage')}}</option>
                                        <option value="fixed" {{old('type') == 'fixed' ? 'selected' : ''}}>{{__('db.Fixed Amount')}}</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Value')}} *</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" class="form-control @error('value') is-invalid @enderror" 
                                               name="value" value="{{old('value')}}" id="coupon_value" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="value_suffix">%</span>
                                        </div>
                                    </div>
                                    @error('value')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Minimum Amount')}}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="number" step="0.01" min="0" class="form-control @error('minimum_amount') is-invalid @enderror" 
                                               name="minimum_amount" value="{{old('minimum_amount')}}">
                                    </div>
                                    <small class="form-text text-muted">{{__('db.Minimum purchase amount to use this coupon')}}</small>
                                    @error('minimum_amount')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6" id="max_discount_field" style="display: none;">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Maximum Discount')}}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="number" step="0.01" min="0" class="form-control @error('maximum_discount') is-invalid @enderror" 
                                               name="maximum_discount" value="{{old('maximum_discount')}}">
                                    </div>
                                    <small class="form-text text-muted">{{__('db.Maximum discount amount (for percentage coupons)')}}</small>
                                    @error('maximum_discount')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Usage Limit')}}</label>
                                    <input type="number" min="1" class="form-control @error('usage_limit') is-invalid @enderror" 
                                           name="usage_limit" value="{{old('usage_limit')}}"
                                           placeholder="{{__('db.Leave empty for unlimited')}}">
                                    <small class="form-text text-muted">{{__('db.Maximum number of times this coupon can be used')}}</small>
                                    @error('usage_limit')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Valid From')}}</label>
                                    <input type="date" class="form-control @error('valid_from') is-invalid @enderror" 
                                           name="valid_from" value="{{old('valid_from')}}">
                                    @error('valid_from')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Valid Until')}}</label>
                                    <input type="date" class="form-control @error('valid_until') is-invalid @enderror" 
                                           name="valid_until" value="{{old('valid_until')}}">
                                    @error('valid_until')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Applicable Packages')}}</label>
                                    <select class="form-control" name="applicable_packages[]" multiple style="height: 120px;">
                                        @foreach($packages as $package)
                                            <option value="{{$package->id}}" {{in_array($package->id, old('applicable_packages', [])) ? 'selected' : ''}}>
                                                {{$package->name}} - ${{number_format($package->price, 2)}}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">{{__('db.Select packages this coupon applies to. Leave empty to apply to all packages.')}}</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{old('is_active', true) ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="is_active" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Active')}}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{route('superadmin.coupons.index')}}" class="btn btn-secondary" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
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

@push('js')
<script>
document.getElementById('coupon_type').addEventListener('change', function() {
    const type = this.value;
    const valueSuffix = document.getElementById('value_suffix');
    const maxDiscountField = document.getElementById('max_discount_field');
    
    if (type === 'percentage') {
        valueSuffix.textContent = '%';
        maxDiscountField.style.display = 'block';
    } else {
        valueSuffix.textContent = '$';
        maxDiscountField.style.display = 'none';
    }
});
</script>
@endpush

