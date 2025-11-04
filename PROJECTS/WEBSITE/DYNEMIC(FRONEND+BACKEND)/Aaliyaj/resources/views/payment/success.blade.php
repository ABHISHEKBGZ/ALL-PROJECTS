@extends('front.layouts.app')

@section('main')
<section class="section-5 ">
    <div class="container">
        <div class="py-5">
            <div class="row d-flex justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h1 class="card-title text-center">Payment Successful</h1>
                            <p class="card-text text-center">Thank you for your payment. Your transaction has been completed successfully.</p>
                            
                            <div class="alert alert-success">
                                <strong>Job:</strong> {{ $job->title ?? 'N/A' }}<br>
                                <strong>Payment ID:</strong> {{ $payment->razorpay_payment_id ?? 'N/A' }}<br>
                                <strong>Status:</strong> {{ $payment->status ?? 'N/A' }}
                            </div>

                            @if($payoutMessage)
                                <div class="alert alert-info">{{ $payoutMessage }}</div>
                            @endif

                            @if($payoutError)
                                <div class="alert alert-danger">{{ $payoutError }}</div>
                            @endif

                            <div class="text-center">
                                <a href="{{ route('home') }}" class="btn btn-primary">Go to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
