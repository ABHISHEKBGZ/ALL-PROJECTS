<?php $__env->startSection('main'); ?>
<section class="section-5">
    <div class="container">
        <div class="py-5">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    <?php echo $__env->make('front.account.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                            <h3 class="mb-0">₹<?php echo e(number_format($totalSent, 2)); ?></h3>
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
                                            <?php if($recentSentTransactions->count() > 0): ?>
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
                                                            <?php $__currentLoopData = $recentSentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td class="text-truncate" style="max-width: 100px;"><?php echo e($transaction->job->title ?? 'N/A'); ?></td>
                                                                    <td>₹<?php echo e(number_format($transaction->job->salary ?? 0, 2)); ?></td>
                                                                    <td>
                                                                        <?php if($transaction->status == 'completed'): ?>
                                                                            <span class="badge bg-success">✓</span>
                                                                        <?php elseif($transaction->status == 'pending'): ?>
                                                                            <span class="badge bg-warning">⏳</span>
                                                                        <?php else: ?>
                                                                            <span class="badge bg-danger">✗</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center py-3">
                                                    <i class="fa fa-inbox text-muted mb-2"></i>
                                                    <p class="text-muted small">No sent payments</p>
                                                </div>
                                            <?php endif; ?>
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
                                            <h3 class="mb-0">₹<?php echo e(number_format($totalReceived, 2)); ?></h3>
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
                                            <?php if($recentReceivedTransactions->count() > 0): ?>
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
                                                            <?php $__currentLoopData = $recentReceivedTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td class="text-truncate" style="max-width: 100px;"><?php echo e($transaction->job->title ?? 'N/A'); ?></td>
                                                                    <td>₹<?php echo e(number_format($transaction->job->salary ?? 0, 2)); ?></td>
                                                                    <td>
                                                                        <?php if($transaction->status == 'completed'): ?>
                                                                            <span class="badge bg-success">✓</span>
                                                                        <?php elseif($transaction->status == 'pending'): ?>
                                                                            <span class="badge bg-warning">⏳</span>
                                                                        <?php else: ?>
                                                                            <span class="badge bg-danger">✗</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center py-3">
                                                    <i class="fa fa-inbox text-muted mb-2"></i>
                                                    <p class="text-muted small">No received payments</p>
                                                </div>
                                            <?php endif; ?>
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
                                            <h3 class="mb-0"><?php echo e($pendingReceived); ?></h3>
                                            <small>Awaiting completion</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <h5 class="card-title">Pending Sent</h5>
                                            <h3 class="mb-0"><?php echo e($pendingSent); ?></h3>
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
                                                <a href="<?php echo e(route('account.myJobApplications')); ?>" class="btn btn-outline-primary">
                                                    <i class="fa fa-list me-1"></i>View Applied Jobs
                                                </a>
                                                <a href="<?php echo e(route('jobs')); ?>" class="btn btn-outline-success">
                                                    <i class="fa fa-search me-1"></i>Find New Jobs
                                                </a>
                                                <a href="<?php echo e(route('bank-details.show')); ?>" class="btn btn-outline-info">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/front/account/wallet.blade.php ENDPATH**/ ?>