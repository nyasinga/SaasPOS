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
                        {{__('db.All Clients')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.Manage all your tenant clients')}}
                    </p>
                </div>
                <div>
                    <button type="button"
                            class="btn btn-primary"
                            data-toggle="modal"
                            data-target="#addClientModal"
                            style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                        <i class="dripicons-plus mr-2"></i>{{__('db.Add Client')}}
                    </button>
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
                        <i class="dripicons-user-group mr-2" style="color: #7c5cc4;"></i>{{__('db.Clients List')}}
                    </h5>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="margin-bottom: 0;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.ID')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Company Name')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Email')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Phone')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Package')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Expiry Date')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">{{__('db.Status')}}</th>
                                    <th style="border: none; padding: 15px; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; text-align: center;">{{__('db.Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $tenant)
                                <tr style="border-bottom: 1px solid #e9ecef; transition: background 0.2s;">
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #7c5cc4;">{{$tenant->id}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <div style="font-weight: 500; color: #2c3e50;">{{$tenant->company_name ?? '-'}}</div>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">{{$tenant->email ?? '-'}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        <span style="color: #6c757d;">{{$tenant->phone_number ?? '-'}}</span>
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($tenant->package)
                                            <span class="badge" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                                {{$tenant->package->name}}
                                            </span>
                                        @else
                                            <span style="color: #6c757d;">-</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($tenant->expiry_date)
                                            <span style="color: #6c757d;">{{$tenant->expiry_date->format('M d, Y')}}</span>
                                        @else
                                            <span style="color: #6c757d;">-</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle;">
                                        @if($tenant->isExpired())
                                            <span class="badge badge-danger" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Expired')}}</span>
                                        @elseif($tenant->expiry_date)
                                            <span class="badge badge-success" style="padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.Active')}}</span>
                                        @else
                                            <span class="badge" style="background: #17a2b8; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">{{__('db.No Expiry')}}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 18px 15px; vertical-align: middle; text-align: center;">
                                        <div class="btn-group" role="group">
                                            <a href="{{route('superadmin.tenants.show', $tenant->id)}}" 
                                               class="btn btn-sm btn-info" 
                                               style="border-radius: 6px; padding: 6px 12px; margin-right: 5px;"
                                               title="{{__('db.View')}}">
                                                <i class="dripicons-preview"></i>
                                            </a>
                                            <a href="{{route('superadmin.tenants.edit', $tenant->id)}}" 
                                               class="btn btn-sm btn-warning" 
                                               style="border-radius: 6px; padding: 6px 12px;"
                                               title="{{__('db.Edit')}}">
                                                <i class="dripicons-document-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center" style="padding: 40px 15px;">
                                        <div style="color: #6c757d;">
                                            <i class="dripicons-user-group" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                                            <div style="font-size: 16px; font-weight: 500;">{{__('db.No clients found')}}</div>
                                            <div style="font-size: 14px; margin-top: 5px;">{{__('db.Start by adding your first client')}}</div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Client Modal -->
<div id="addClientModal" tabindex="-1" role="dialog" aria-labelledby="addClientModalLabel" aria-hidden="true" class="modal fade text-left" data-backdrop="static" data-keyboard="true" style="display: none;">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <form action="{{route('superadmin.tenants.store')}}" method="POST" id="add-client-form">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #7c5cc4 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0; padding: 20px 25px;">
                    <h5 id="addClientModalLabel" class="modal-title" style="font-weight: 600; font-size: 20px;">
                        <i class="dripicons-plus mr-2"></i>{{__('db.Add Client')}}
                    </h5>
                    <button type="button" data-dismiss="modal" data-close-modal="addClientModal" aria-label="Close" class="close" style="color: white; opacity: 0.9;">
                        <span aria-hidden="true" style="font-size: 28px; line-height: 1;">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <p class="text-muted mb-4" style="font-size: 13px;">
                        <i class="dripicons-information mr-1"></i>{{__('db.The field labels marked with * are required input fields.')}}
                    </p>
                    
                    @if(session('error'))
                        <div class="alert alert-danger" style="border-radius: 8px;">{{session('error')}}</div>
                    @endif

                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="package_id" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Package')}} *</label>
                                <select class="form-control custom-dropdown @error('package_id') is-invalid @enderror" 
                                        id="package_id" name="package_id" required
                                        style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    <option value="">{{__('db.Select Package')}}</option>
                                    @if(isset($packages) && $packages->count() > 0)
                                        @foreach($packages as $package)
                                            <option value="{{$package->id}}" {{old('package_id') == $package->id ? 'selected' : ''}}>
                                                {{$package->name}}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('package_id')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="company_name" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Company Name')}} *</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                       id="company_name" name="company_name" value="{{old('company_name')}}" 
                                       placeholder="{{__('db.company name...')}}" required
                                       style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                @error('company_name')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="name" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.UserName')}} *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{old('name', 'superadmin')}}" 
                                       placeholder="{{__('db.username...')}}" required
                                       style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                @error('name')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Email')}} *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{old('email')}}" 
                                       placeholder="{{__('db.email...')}}" required
                                       style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                @error('email')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 10px; display: block;">{{__('db.Subscription Type')}} *</label>
                                <div class="subscription-type-group" style="display: flex; flex-direction: column; gap: 10px;">
                                    <div class="custom-control custom-radio" style="padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; transition: all 0.3s; cursor: pointer;">
                                        <input type="radio" id="free_trial" name="subscription_type" value="free_trial" 
                                               class="custom-control-input" {{old('subscription_type', 'free_trial') == 'free_trial' ? 'checked' : ''}} required>
                                        <label class="custom-control-label" for="free_trial" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Free Trial')}}
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio" style="padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; transition: all 0.3s; cursor: pointer;">
                                        <input type="radio" id="monthly" name="subscription_type" value="monthly" 
                                               class="custom-control-input" {{old('subscription_type') == 'monthly' ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="monthly" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Monthly')}}
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio" style="padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; transition: all 0.3s; cursor: pointer;">
                                        <input type="radio" id="yearly" name="subscription_type" value="yearly" 
                                               class="custom-control-input" {{old('subscription_type') == 'yearly' ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="yearly" style="font-weight: 500; color: #2c3e50; cursor: pointer;">
                                            {{__('db.Yearly')}}
                                        </label>
                                    </div>
                                </div>
                                @error('subscription_type')
                                    <div class="text-danger mt-2"><small>{{$message}}</small></div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone_number" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Phone Number')}} *</label>
                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" name="phone_number" value="{{old('phone_number')}}" 
                                       placeholder="{{__('db.contact number...')}}" required
                                       style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Password')}} *</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" value="{{old('password')}}" required
                                       style="border-radius: 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                @error('password')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="subdomain" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">{{__('db.Subdomain')}}</label>
                                <div class="input-group">
                                    <input type="text" class="form-control @error('subdomain') is-invalid @enderror" 
                                           id="subdomain" name="subdomain" value="{{old('subdomain')}}" 
                                           placeholder="{{__('db.subdomain...')}}"
                                           style="border-radius: 8px 0 0 8px; padding: 10px 15px; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    <div class="input-group-append">
                                        <span class="input-group-text" style="background: #f8f9fa; border: 2px solid #e9ecef; border-left: none; border-radius: 0 8px 8px 0; color: #6c757d; font-weight: 500;">{{ '@' . ($central_domain ?? env('CENTRAL_DOMAIN', 'saleprosaas.com')) }}</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted mt-2" style="font-size: 12px;">
                                    <i class="dripicons-information mr-1"></i>{{__('db.Leave empty to auto-generate from company name')}}
                                </small>
                                @error('subdomain')
                                    <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa; border-top: 2px solid #e9ecef; border-radius: 0 0 12px 12px; padding: 20px 25px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-close-modal="addClientModal" style="border-radius: 8px; padding: 10px 20px; font-weight: 500;">
                        {{__('db.Close')}}
                    </button>
                    <button type="submit" class="btn btn-primary" style="background-color: #7c5cc4; border-color: #7c5cc4; border-radius: 8px; padding: 10px 25px; font-weight: 500; box-shadow: 0 4px 12px rgba(124, 92, 196, 0.3);">
                        <i class="dripicons-checkmark mr-2"></i>{{__('db.Submit')}}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Add Client Modal -->

@endsection

@push('js')
<style>
/* Table row hover effect */
.table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Form input focus styles */
.form-control:focus {
    border-color: #7c5cc4 !important;
    box-shadow: 0 0 0 0.2rem rgba(124, 92, 196, 0.25) !important;
}

/* Subscription type radio button hover */
.subscription-type-group .custom-control:hover {
    border-color: #7c5cc4 !important;
    background: #f8f9ff;
}

.subscription-type-group .custom-control-input:checked ~ .custom-control-label {
    color: #7c5cc4 !important;
    font-weight: 600;
}

.subscription-type-group .custom-control-input:checked ~ .custom-control-label::before {
    border-color: #7c5cc4 !important;
    background-color: #7c5cc4 !important;
}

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

/* Modal fixes - Ensure proper layering */
.modal-backdrop {
    z-index: 1040 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
}

#addClientModal {
    z-index: 1050 !important;
}

#addClientModal .modal-dialog {
    z-index: 1051 !important;
    margin: 1.75rem auto;
    position: relative;
}

#addClientModal .modal-content {
    z-index: 1052 !important;
    pointer-events: auto !important;
    position: relative;
}

/* Ensure modal body is interactive */
#addClientModal .modal-body,
#addClientModal .modal-header,
#addClientModal .modal-footer {
    pointer-events: auto !important;
}

/* Ensure form elements are enabled */
#addClientModal input,
#addClientModal select,
#addClientModal textarea,
#addClientModal button {
    pointer-events: auto !important;
}

/* Hide loader when modal is open */
body.modal-open #loader,
#loader {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    z-index: -1 !important;
}

/* Force modal to be on top and interactive */
body.modal-open {
    overflow: hidden;
    padding-right: 0 !important;
}

body.modal-open .modal-backdrop {
    z-index: 1040 !important;
    pointer-events: none !important; /* Disable backdrop clicks entirely */
}

/* Re-enable backdrop clicks only outside modal area via JavaScript */

body.modal-open #addClientModal {
    z-index: 1050 !important;
    pointer-events: none !important; /* Important: modal container doesn't capture events */
    display: block !important;
}

body.modal-open #addClientModal .modal-dialog {
    z-index: 1051 !important;
    pointer-events: auto !important; /* Dialog captures events */
    position: relative;
}

body.modal-open #addClientModal .modal-content {
    z-index: 1052 !important;
    pointer-events: auto !important;
    position: relative;
}

/* Modal container: no pointer events (clicks pass through) */
#addClientModal {
    pointer-events: none !important;
}

/* Modal dialog: captures all clicks */
#addClientModal .modal-dialog {
    pointer-events: auto !important;
    position: relative;
    z-index: 1051 !important;
}

/* Modal content and all children: interactive */
#addClientModal .modal-dialog * {
    pointer-events: auto !important;
    user-select: auto !important;
}

#addClientModal .modal-content {
    pointer-events: auto !important;
    position: relative;
    z-index: 1052 !important;
}

#addClientModal input:not([disabled]),
#addClientModal select:not([disabled]),
#addClientModal textarea:not([disabled]),
#addClientModal button:not([disabled]) {
    pointer-events: auto !important;
    cursor: text !important;
    user-select: text !important;
}

#addClientModal button:not([disabled]) {
    cursor: pointer !important;
}

#addClientModal select:not([disabled]) {
    cursor: pointer !important;
    position: relative !important;
    z-index: 9999 !important;
}

/* Ensure select dropdown menus appear above everything */
#addClientModal select option,
.bootstrap-select,
.bootstrap-select .dropdown-menu,
select.form-control + .dropdown-menu {
    z-index: 10000 !important;
    pointer-events: auto !important;
}

/* Native select dropdown */
#addClientModal select {
    z-index: 9999 !important;
}

/* When select is focused/active, ensure dropdown can appear */
#addClientModal select:focus,
#addClientModal select:active {
    z-index: 10000 !important;
    position: relative !important;
}

/* Ensure modal backdrop doesn't block modal content */
/* Removed duplicate rules - handled above */

/* Force everything to be interactive when modal is open */
body.modal-open #addClientModal,
body.modal-open #addClientModal * {
    pointer-events: auto !important;
    user-select: auto !important;
}

body.modal-open #addClientModal .modal-dialog {
    pointer-events: auto !important;
    z-index: 1051 !important;
}

body.modal-open #addClientModal .modal-content {
    pointer-events: auto !important;
    z-index: 1052 !important;
}
</style>
<script>
console.log('Tenants index script loaded');

$(document).ready(function() {
    console.log('Document ready, jQuery version:', $.fn.jquery);
    console.log('Add Client button exists:', $('button[data-target="#addClientModal"]').length);
    console.log('Modal exists:', $('#addClientModal').length);
    
    // Handle Add Client button click
    $('button[data-target="#addClientModal"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Add Client button clicked');
        
        // Aggressively remove any overlays
        $('#loader').remove();
        $('.loader').remove();
        $('body').removeClass('layout-preload');
        
        // Remove any existing modal backdrops
        $('.modal-backdrop').remove();
        
        // Find and hide any divs that might be overlaying
        $('body > div').each(function() {
            var $el = $(this);
            var zIndex = parseInt($el.css('z-index')) || 0;
            var id = $el.attr('id');
            if (zIndex >= 1000 && id !== 'addClientModal' && !$el.hasClass('modal-backdrop') && id !== 'loader') {
                console.log('Hiding overlay:', id, 'z-index:', zIndex);
                $el.hide();
            }
        });
        
        // Show modal
        var $modal = $('#addClientModal');
        console.log('Showing modal, element exists:', $modal.length);
        
        // Remove any existing backdrop event listeners
        $('.modal-backdrop').off('click');
        
        $modal.modal({
            backdrop: 'static', // Prevent backdrop click from closing modal
            keyboard: true,
            show: true
        });
        
        // After modal is initialized, remove backdrop click handler
        setTimeout(function() {
            $('.modal-backdrop').off('click.bs.modal');
            $('.modal-backdrop').css('pointer-events', 'none');
            console.log('Backdrop click handlers removed');
        }, 100);
        
        // Force modal to be interactive immediately
        setTimeout(function() {
            console.log('Setting modal styles, modal element:', $modal[0]);
            
            // Remove loader completely
            $('#loader').remove();
            $('.loader').remove();
            
            // Check for any overlays
            $('body > div').each(function() {
                var $el = $(this);
                var zIndex = parseInt($el.css('z-index')) || 0;
                var id = $el.attr('id');
                if (zIndex >= 1000 && id !== 'addClientModal' && !$el.hasClass('modal-backdrop')) {
                    console.log('Found potential overlay:', id, 'z-index:', zIndex, 'display:', $el.css('display'));
                    if (id !== 'loader') {
                        $el.css('display', 'none');
                    }
                }
            });
            
            $modal.css({
                'display': 'block !important',
                'z-index': '1050 !important',
                'pointer-events': 'none !important', // Container doesn't capture
                'visibility': 'visible !important',
                'opacity': '1 !important'
            });
            
            var $dialog = $modal.find('.modal-dialog');
            $dialog.css({
                'pointer-events': 'auto !important',
                'z-index': '1051 !important',
                'position': 'relative'
            }).on('click mousedown touchstart', function(e) {
                console.log('Dialog captured click:', e.target);
                e.stopPropagation();
                e.stopImmediatePropagation();
            });
            
            var $content = $modal.find('.modal-content');
            $content.css({
                'pointer-events': 'auto !important',
                'z-index': '1052 !important'
            }).on('click mousedown touchstart', function(e) {
                console.log('Content captured click:', e.target);
                e.stopPropagation();
                e.stopImmediatePropagation();
            });
            
            // Also capture on all form elements
            $modal.find('input, select, textarea, button, label').on('click mousedown', function(e) {
                console.log('Form element captured click:', this.id || this.name || this.tagName);
                e.stopPropagation();
                e.stopImmediatePropagation();
            });
            
            // Enable all inputs and make them directly focusable
            $modal.find('input, select, textarea, button').each(function() {
                var $el = $(this);
                $el.prop('disabled', false);
                $el.prop('readonly', false);
                $el.css({
                    'pointer-events': 'auto !important',
                    'cursor': ($el.is('select') || $el.is('button')) ? 'pointer' : 'text',
                    'opacity': '1',
                    'z-index': '9999'
                });
                // Remove tabindex restrictions
                $el.removeAttr('tabindex');
            });
            
            console.log('Modal should be interactive now. Inputs found:', $modal.find('input, select').length);
            
            // Try to focus first input directly
            var firstInput = $modal.find('input:not([type="hidden"]):first, select:first')[0];
            if (firstInput) {
                console.log('Attempting to focus first input:', firstInput.id || firstInput.name);
                try {
                    firstInput.focus();
                    firstInput.click();
                } catch(err) {
                    console.error('Error focusing input:', err);
                }
            }
        }, 200);
    });
    
    // Comprehensive click testing
    $(document).on('click', 'body', function(e) {
        console.log('Body clicked at:', e.target, 'z-index:', $(e.target).css('z-index'));
    });
    
    $(document).on('click', '#addClientModal', function(e) {
        console.log('Modal container clicked!', e.target);
        e.stopPropagation();
    });
    
    $(document).on('click', '#addClientModal .modal-dialog', function(e) {
        console.log('Modal dialog clicked!', e.target);
        e.stopPropagation(); // CRITICAL: Stop clicks from reaching backdrop
        e.stopImmediatePropagation();
    });
    
    $(document).on('click', '#addClientModal .modal-content', function(e) {
        console.log('Modal content clicked!', e.target);
        e.stopPropagation(); // CRITICAL: Stop clicks from reaching backdrop
        e.stopImmediatePropagation();
    });
    
    $(document).on('click', '#addClientModal input, #addClientModal textarea', function(e) {
        console.log('Input clicked:', this.id || this.name, this);
        e.stopPropagation(); // CRITICAL: Stop clicks from reaching backdrop
        e.stopImmediatePropagation();
        $(this).focus();
        return true; // Allow default behavior
    });
    
    // Special handling for select elements to allow dropdown to open
    $(document).on('click mousedown', '#addClientModal select', function(e) {
        console.log('Select clicked:', this.id || this.name, this);
        e.stopPropagation(); // Stop from reaching backdrop
        // Don't stop immediate propagation - allow native select behavior
        var $select = $(this);
        // Force the select to be focusable and clickable
        $select.prop('disabled', false);
        $select.css({
            'pointer-events': 'auto',
            'cursor': 'pointer',
            'z-index': '10000',
            'position': 'relative'
        });
        // Allow default behavior to open dropdown
        this.focus();
        return true; // Allow default
    });
    
    // Handle when select dropdown menu appears
    $(document).on('focus', '#addClientModal select', function() {
        var $select = $(this);
        $select.css('z-index', '10000');
        // Ensure any dropdown menu that appears is on top
        setTimeout(function() {
            $('select option, .dropdown-menu').css({
                'z-index': '10001',
                'pointer-events': 'auto'
            });
        }, 10);
    });
    
    // Also handle when select dropdown opens
    $(document).on('focus', '#addClientModal select', function(e) {
        console.log('Select focused:', this.id || this.name);
        e.stopPropagation();
        $(this).prop('disabled', false);
    });
    
    // Prevent backdrop from capturing ANY clicks when modal is open
    $(document).on('click mousedown touchstart', '.modal-backdrop', function(e) {
        var $modal = $('#addClientModal');
        if ($modal.hasClass('show')) {
            var $dialog = $modal.find('.modal-dialog');
            if ($dialog.length) {
                var dialogRect = $dialog[0].getBoundingClientRect();
                var clickX = e.clientX || (e.originalEvent && e.originalEvent.clientX) || 0;
                var clickY = e.clientY || (e.originalEvent && e.originalEvent.clientY) || 0;
                
                // Check if click is within modal dialog bounds
                if (clickX >= dialogRect.left && clickX <= dialogRect.right &&
                    clickY >= dialogRect.top && clickY <= dialogRect.bottom) {
                    console.log('Click on backdrop but within modal dialog - preventing and forwarding');
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    
                    // Forward the click to the element under the cursor
                    var elementBelow = document.elementFromPoint(clickX, clickY);
                    if (elementBelow && $modal.find(elementBelow).length) {
                        $(elementBelow).trigger('click');
                    }
                    return false;
                }
            }
        }
    });
    
    // Test mousedown as well
    $(document).on('mousedown', '#addClientModal input, #addClientModal select', function(e) {
        console.log('Input mousedown:', this.id || this.name);
        $(this).focus();
    });
    
    // Auto-generate subdomain from company name
    $(document).on('blur', '#company_name', function() {
        const subdomainInput = document.getElementById('subdomain');
        if (subdomainInput && !subdomainInput.value && this.value) {
            let subdomain = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            subdomainInput.value = subdomain;
        }
    });

    // Reset form when modal is closed
    $('#addClientModal').on('hidden.bs.modal', function () {
        const form = document.getElementById('add-client-form');
        const nameInput = document.getElementById('name');
        const freeTrialRadio = document.getElementById('free_trial');
        
        if (form) form.reset();
        if (nameInput) nameInput.value = 'superadmin';
        if (freeTrialRadio) freeTrialRadio.checked = true;
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    });

    // Ensure modal shows properly and remove any overlays
    $('#addClientModal').on('show.bs.modal', function () {
        // Aggressively remove/hide loader
        $('#loader').remove();
        $('.loader').remove();
        $('body').removeClass('layout-preload');
        
        var $modal = $(this);
        
        // Set proper z-index and pointer-events BEFORE modal shows
        // Modal container should NOT capture events (allows backdrop clicks to close)
        $modal.css({
            'z-index': '1050',
            'pointer-events': 'none' // Container doesn't capture events
        });
        
        // Modal dialog SHOULD capture events (makes form interactive)
        $modal.find('.modal-dialog').css({
            'z-index': '1051',
            'pointer-events': 'auto', // Dialog captures events
            'position': 'relative'
        });
        
        // Modal content should also capture events
        $modal.find('.modal-content').css({
            'z-index': '1052',
            'pointer-events': 'auto',
            'position': 'relative'
        });
        
        // Ensure backdrop is below modal and doesn't capture clicks
        $('.modal-backdrop').css({
            'z-index': '1040',
            'pointer-events': 'none' // Disable backdrop clicks
        });
        
        // Ensure all form elements are enabled
        $modal.find('input, select, textarea, button').prop('disabled', false);
        $modal.find('input, select, textarea, button').prop('readonly', false);
    });
    
    // Also handle when modal is shown (after animation)
    $('#addClientModal').on('shown.bs.modal', function () {
        var $modal = $(this);
        
        // Final check to ensure loader is gone
        $('#loader').remove();
        $('.loader').remove();
        
        // CRITICAL: Ensure modal container doesn't block, but dialog does
        $modal.css({
            'display': 'block',
            'z-index': '1050',
            'pointer-events': 'none' // Container doesn't capture
        });
        
        $modal.find('.modal-dialog').css({
            'pointer-events': 'auto', // Dialog captures
            'z-index': '1051',
            'position': 'relative'
        });
        
        $modal.find('.modal-content').css({
            'pointer-events': 'auto',
            'z-index': '1052'
        });
        
        // Ensure backdrop is below modal and doesn't capture clicks
        $('.modal-backdrop').css({
            'z-index': '1040',
            'pointer-events': 'none' // Disable backdrop clicks
        });
        
        // Remove any other overlays
        $('body > div').each(function() {
            var $el = $(this);
            var zIndex = parseInt($el.css('z-index')) || 0;
            var id = $el.attr('id');
            if (zIndex >= 1040 && zIndex < 1050 && 
                !$el.hasClass('modal-backdrop') && 
                id !== 'addClientModal' && 
                id !== 'loader') {
                $el.hide();
            }
        });
        
        // Ensure all form elements are enabled and interactive
        $modal.find('input, select, textarea, button').each(function() {
            var $el = $(this);
            $el.prop('disabled', false);
            $el.prop('readonly', false);
            
            if ($el.is('select')) {
                // Special handling for select elements
                $el.css({
                    'pointer-events': 'auto',
                    'cursor': 'pointer',
                    'opacity': '1',
                    'z-index': '9999'
                });
                // Remove any event listeners that might block
                $el.off('click.prevent');
                $el.off('mousedown.prevent');
            } else {
                $el.css({
                    'pointer-events': 'auto',
                    'cursor': ($el.is('button')) ? 'pointer' : 'text',
                    'user-select': 'text',
                    'opacity': '1'
                });
            }
        });
        
        // Initialize selectpicker if it's being used
        if (typeof $.fn.selectpicker !== 'undefined') {
            $modal.find('select').selectpicker('refresh');
        }
        
        // Test focus on first input
        setTimeout(function() {
            var firstInput = $modal.find('input:not([type="hidden"]):first, select:first');
            if (firstInput.length) {
                try {
                    firstInput[0].focus();
                } catch(e) {
                    console.log('Focus error:', e);
                }
            }
        }, 100);
    });
    
    // Clean up on modal hide
    $('#addClientModal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    });

    $(document).on('click', '[data-close-modal]', function () {
        var target = $(this).data('close-modal');
        if (target) {
            $('#' + target).modal('hide');
        }
    });
});
</script>
@endpush
