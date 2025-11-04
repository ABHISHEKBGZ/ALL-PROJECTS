@extends('front.layouts.app')

@section('main')
<section class="section-5">
    <div class="container">
        <div class="py-5">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    @include('front.account.sidebar')
                </div>

                <!-- Main Content -->
                <div class="col-md-9">
                    <div class="card border-0 shadow mb-4">
                        <div class="card-header bg-primary text-black">
                            <h4 class="mb-0"><i class="fa fa-wallet me-2"></i>My Wallet</h4>
                        </div>
                        <div class="card-body">
                            <!-- sent Transactions -->
                            <div class="row">
                                <!-- sent Transactions -->
                                <div class="col-md-6">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Total Sent</h5>
                                            <h3 class="mb-0">₹{{ number_format($totalSent, 2) }}</h3>
                                            <small>On job payments</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sent Transactions -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fa fa-arrow-up me-2"></i>Sent Payments</h6>
                                        </div>
                                        <div class="card-body">
                                            @if($recentSentTransactions->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Job</th>
                                                                <th>Amount</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($recentSentTransactions as $transaction)
                                                                <tr>
                                                                    <td class="text-truncate" style="max-width: 100px;">{{ $transaction->job->title ?? 'N/A' }}</td>
                                                                    <td>₹{{ number_format($transaction->job->salary ?? 0, 2) }}</td>
                                                                    <td>
                                                                        @if($transaction->status == 'completed')
                                                                            <span class="badge bg-success">✓</span>
                                                                        @elseif($transaction->status == 'pending')
                                                                            <span class="badge bg-warning">⏳</span>
                                                                        @else
                                                                            <span class="badge bg-danger">✗</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="text-center py-3">
                                                    <i class="fa fa-inbox text-muted mb-2"></i>
                                                    <p class="text-muted small">No sent payments</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Wallet Summary -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Total Received</h5>
                                            <h3 class="mb-0">₹{{ number_format($totalReceived, 2) }}</h3>
                                            <small>From completed jobs</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fa fa-arrow-down me-2"></i>Received Payments</h6>
                                        </div>
                                        <div class="card-body">
                                            @if($recentReceivedTransactions->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Job</th>
                                                                <th>Amount</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($recentReceivedTransactions as $transaction)
                                                                <tr>
                                                                    <td class="text-truncate" style="max-width: 100px;">{{ $transaction->job->title ?? 'N/A' }}</td>
                                                                    <td>₹{{ number_format($transaction->job->salary ?? 0, 2) }}</td>
                                                                    <td>
                                                                        @if($transaction->status == 'completed')
                                                                            <span class="badge bg-success">✓</span>
                                                                        @elseif($transaction->status == 'pending')
                                                                            <span class="badge bg-warning">⏳</span>
                                                                        @else
                                                                            <span class="badge bg-danger">✗</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="text-center py-3">
                                                    <i class="fa fa-inbox text-muted mb-2"></i>
                                                    <p class="text-muted small">No received payments</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pending Payments Summary -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Pending Received</h5>
                                            <h3 class="mb-0">{{ $pendingReceived }}</h3>
                                            <small>Awaiting completion</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Pending Sent</h5>
                                            <h3 class="mb-0">{{ $pendingSent }}</h3>
                                            <small>Awaiting processing</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Wallet Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Quick Actions</h6>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('account.myJobApplications') }}" class="btn btn-outline-primary">
                                                    <i class="fa fa-list me-1"></i>View Applied Jobs
                                                </a>
                                                <a href="{{ route('jobs') }}" class="btn btn-outline-success">
                                                    <i class="fa fa-search me-1"></i>Find New Jobs
                                                </a>
                                                <a href="{{ route('bank-details.show') }}" class="btn btn-outline-info">
                                                    <i class="fa fa-bank me-1"></i>Update Bank Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
