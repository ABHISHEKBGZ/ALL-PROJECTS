@extends('front.layouts.app')

@section('main')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-black">
                    <h5 class="mb-0 p-3">Add Bank Details</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('bank-details.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" name="account_holder" class="form-control" 
                                   value="{{ old('account_holder') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control" 
                                   value="{{ old('account_number') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" 
                                   value="{{ old('bank_name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ifsc Code</label>
                            <input type="text" name="branch_code" class="form-control" 
                                   value="{{ old('branch_code') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                            <select name="account_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="savings" @selected(old('account_type') == 'savings')>Savings</option>
                                <option value="checking" @selected(old('account_type') == 'checking')>Checking</option>
                                <option value="business" @selected(old('account_type') == 'business')>Business</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                Save Bank Details
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection