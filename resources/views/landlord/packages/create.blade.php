@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 mt-4">
                <div class="brand-text">
                    <h3 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Add Package')}}</h3>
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

                    <form action="{{route('superadmin.packages.store')}}" method="POST">
                        @csrf
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Name')}} *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{old('name')}}" 
                                           placeholder="{{__('db.package name...')}}" required
                                           style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    @error('name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="price" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Price')}} *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" style="background: #f8f9fa; border: 2px solid #e9ecef; border-right: none; border-radius: 8px 0 0 8px; color: #6c757d; font-weight: 500;">$</span>
                                        </div>
                                        <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{old('price')}}" 
                                               placeholder="0.00" required
                                               style="border-radius: 0 8px 8px 0; padding: 10px 15px; border: 2px solid #e9ecef; border-left: none; transition: all 0.3s;">
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_free_trial" name="is_free_trial" value="1" {{old('is_free_trial') ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="is_free_trial" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Free Trial Package')}}
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{old('is_active', true) ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="is_active" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Active')}}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Description')}}</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="5"
                                              placeholder="{{__('db.package description...')}}"
                                              style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">{{old('description')}}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px;">{{__('db.Features')}}</label>
                                    <small class="text-muted d-block mb-2">{{__('db.Enter features separated by new lines or commas')}}</small>
                                    <textarea class="form-control" 
                                              id="features" name="features" rows="4"
                                              placeholder="{{__('db.Feature 1, Feature 2, Feature 3...')}}"
                                              style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">{{old('features')}}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{route('superadmin.packages.index')}}" 
                                       class="btn btn-secondary" 
                                       style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                                        {{__('db.Cancel')}}
                                    </a>
                                    <button type="submit" 
                                            class="btn btn-primary" 
                                            style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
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
<style>
/* Form input focus styles */
.form-control:focus {
    border-color: #7c5cc4 !important;
    box-shadow: 0 0 0 0.2rem rgba(124, 92, 196, 0.25) !important;
}

.custom-control-input:checked ~ .custom-control-label::before {
    border-color: #7c5cc4 !important;
    background-color: #7c5cc4 !important;
}
</style>
@endpush

