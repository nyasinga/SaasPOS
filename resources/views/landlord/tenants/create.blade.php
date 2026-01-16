@extends('landlord.layout.main')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 mt-4">
                <div class="brand-text">
                    <h3 class="mb-0" style="font-weight: 600; color: #2c3e50;">{{__('db.Add Client')}}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted"><small>{{__('db.The field labels marked with * are required input fields.')}}</small></p>
                    
                    <!-- Success Message -->
                    @if(session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" 
                             style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(40, 167, 69, 0.2); margin-bottom: 20px;">
                            <i class="dripicons-checkmark mr-2"></i><strong>{{__('db.Success')}}!</strong> {{session('message')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" 
                             style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2); margin-bottom: 20px;">
                            <i class="dripicons-warning mr-2"></i><strong>{{__('db.Error')}}!</strong> {{session('error')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="validation-errors" 
                             style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2); margin-bottom: 20px;">
                            <i class="dripicons-warning mr-2"></i><strong>{{__('db.Validation Error')}}!</strong>
                            <ul class="mb-0 mt-2" style="padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{route('superadmin.tenants.store')}}" method="POST">
                        @csrf
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="package_id">{{__('db.Package')}} *</label>
                                    <select class="form-control custom-dropdown @error('package_id') is-invalid @enderror" id="package_id" name="package_id" required>
                                        <option value="">{{__('db.Select Package')}}</option>
                                        @foreach($packages as $package)
                                            <option value="{{$package->id}}" {{old('package_id') == $package->id ? 'selected' : ''}}>
                                                {{$package->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('package_id')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="company_name">{{__('db.Company Name')}} *</label>
                                    <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                           id="company_name" name="company_name" value="{{old('company_name')}}" 
                                           placeholder="{{__('db.company name...')}}" required>
                                    @error('company_name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="name">{{__('db.UserName')}} *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{old('name', 'superadmin')}}" 
                                           placeholder="{{__('db.username...')}}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">{{__('db.Email')}} *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{old('email')}}" 
                                           placeholder="{{__('db.email...')}}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{__('db.Subscription Type')}} *</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="subscription_type" id="free_trial" 
                                                   value="free_trial" {{old('subscription_type', 'free_trial') == 'free_trial' ? 'checked' : ''}} required>
                                            <label class="form-check-label" for="free_trial">
                                                {{__('db.Free Trial')}}
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="subscription_type" id="monthly" 
                                                   value="monthly" {{old('subscription_type') == 'monthly' ? 'checked' : ''}}>
                                            <label class="form-check-label" for="monthly">
                                                {{__('db.Monthly')}}
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="subscription_type" id="yearly" 
                                                   value="yearly" {{old('subscription_type') == 'yearly' ? 'checked' : ''}}>
                                            <label class="form-check-label" for="yearly">
                                                {{__('db.Yearly')}}
                                            </label>
                                        </div>
                                    </div>
                                    @error('subscription_type')
                                        <div class="text-danger"><small>{{$message}}</small></div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone_number">{{__('db.Phone Number')}} *</label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                           id="phone_number" name="phone_number" value="{{old('phone_number')}}" 
                                           placeholder="{{__('db.contact number...')}}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">{{__('db.Password')}} *</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" value="{{old('password')}}" 
                                           minlength="6" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{__('db.Password must be at least 6 characters')}}</small>
                                </div>

                                <div class="form-group">
                                    <label for="subdomain">{{__('db.Subdomain')}}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('subdomain') is-invalid @enderror" 
                                               id="subdomain" name="subdomain" value="{{old('subdomain')}}" 
                                               placeholder="{{__('db.subdomain...')}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ '@' . ($central_domain ?? env('CENTRAL_DOMAIN', 'saleprosaas.com')) }}</span>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">{{__('db.Leave empty to auto-generate from company name')}}</small>
                                    @error('subdomain')
                                        <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary" style="background-color: #7c5cc4; border-color: #7c5cc4;">
                                {{__('db.Submit')}}
                            </button>
                            <a href="{{route('superadmin.tenants.index')}}" class="btn btn-secondary">{{__('db.Cancel')}}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-generate subdomain from company name
document.getElementById('company_name').addEventListener('blur', function() {
    const subdomainInput = document.getElementById('subdomain');
    if (!subdomainInput.value && this.value) {
        // Convert company name to subdomain-friendly format
        let subdomain = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
            .replace(/\s+/g, '-')         // Replace spaces with hyphens
            .replace(/-+/g, '-')          // Replace multiple hyphens with single
            .replace(/^-|-$/g, '');       // Remove leading/trailing hyphens
        subdomainInput.value = subdomain;
    }
});

// Add form submission logging and validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="tenants"]');
    if (!form) return;
    
    // Scroll to validation errors if they exist
    const validationErrors = document.getElementById('validation-errors');
    if (validationErrors) {
        validationErrors.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // Highlight invalid fields
        const invalidFields = form.querySelectorAll('.is-invalid');
        invalidFields.forEach(field => {
            field.style.borderColor = '#dc3545';
            field.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
        });
    }
    
    // Auto-dismiss success messages after 5 seconds
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(function() {
            $(successAlert).fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        console.log('Form submitting...');
        
        // Remove previous client-side validation errors
        const previousErrorDivs = form.querySelectorAll('.client-side-error');
        previousErrorDivs.forEach(div => div.remove());
        
        // Client-side password validation
        const passwordInput = document.getElementById('password');
        if (passwordInput && passwordInput.value.length < 6) {
            e.preventDefault();
            passwordInput.classList.add('is-invalid');
            passwordInput.style.borderColor = '#dc3545';
            passwordInput.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
            
            let errorDiv = passwordInput.nextElementSibling;
            if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback client-side-error';
                passwordInput.parentNode.insertBefore(errorDiv, passwordInput.nextSibling);
            }
            errorDiv.textContent = 'The password field must be at least 6 characters.';
            passwordInput.focus();
            
            // Scroll to password field
            passwordInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Show notification
            showNotification('Password must be at least 6 characters', 'danger');
            return false;
        }
        
        // Show loading state on submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Please wait...';
            submitBtn.setAttribute('data-original-text', originalText);
        }
    });
    
    // Function to show notification
    function showNotification(message, type = 'info') {
        const alertClass = type === 'danger' ? 'alert-danger' : 'alert-info';
        const icon = type === 'danger' ? 'dripicons-warning' : 'dripicons-information';
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
        alertDiv.style.cssText = 'border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2); margin-bottom: 20px; position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            <i class="${icon} mr-2"></i>${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto-remove after 5 seconds
        setTimeout(function() {
            alertDiv.remove();
        }, 5000);
    }
});
</script>

@push('css')
<style>
.custom-dropdown {
    border-radius: 8px;
    padding: 10px 15px;
    border: 2px solid #e9ecef;
    font-weight: 500;
    color: #2c3e50;
    background-color: #fff;
    appearance: none;
}

.custom-dropdown:focus {
    border-color: #7c5cc4;
    box-shadow: 0 0 0 0.2rem rgba(124, 92, 196, 0.15);
}

.custom-dropdown option {
    color: #2c3e50;
}
</style>
@endpush

@endsection
