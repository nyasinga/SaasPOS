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
                        {{__('db.Support Tickets')}}
                    </h2>
                    <p class="text-muted mb-0" style="font-size: 15px;">
                        {{__('db.Manage customer support tickets')}}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body text-center" style="padding: 60px 20px;">
                    <i class="dripicons-message" style="font-size: 64px; color: #7c5cc4; opacity: 0.3; margin-bottom: 20px;"></i>
                    <h4 style="color: #2c3e50; font-weight: 600; margin-bottom: 10px;">{{__('db.Support Ticket Management')}}</h4>
                    <p class="text-muted" style="font-size: 16px;">
                        {{__('db.This feature is coming soon. Support ticket management functionality will be available here.')}}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

