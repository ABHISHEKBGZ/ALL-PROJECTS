@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
<div class="row my-3">
 <div class="row">
    <div class="col">
        <div aria-label="breadcrumb" class=" rounded-3 p-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('account.profile') }}" >Profile</a></li>
                <li class="breadcrumb-item active"><a style="color:black;">Bank Detail</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="col-11 m-2">
     @include('front.message')
    <div class="card">
        <div class="card-header bg-primary text-black">
            <h5 class="mb-0 p-3">Bank Details</h5>
        </div>
        <div class="card-body">
            @if($details)
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Account Holder:</strong>
                        <p>{{ $details['account_holder'] }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Account Number:</strong>
                        <p>{{ $details['account_number'] }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Bank Name:</strong>
                        <p>{{ $details['bank_name'] }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Branch Code:</strong>
                        <p>{{ $details['branch_code'] }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Account Type:</strong>
                        <p>{{ ucfirst($details['account_type']) }}</p>
                    </div>
                </div>
                
                @if($details)
    <!-- ... existing show code ... -->
                <div class="mt-3">
                    <a href="{{ route('bank-details.edit') }}" class="btn btn-outline-primary">
                        Edit Details
                    </a>
                </div>
                @endif
            @else
                <div class="alert alert-warning">
                    No bank details found. 
                   <a href="{{ route('bank-details.create') }}" class="btn btn-primary">
                        <i class="bi bi-bank"></i> Add Bank Details
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection