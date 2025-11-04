<?php $__env->startSection('main'); ?>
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
                                <strong>Job:</strong> <?php echo e($job->title ?? 'N/A'); ?><br>
                                <strong>Payment ID:</strong> <?php echo e($payment->razorpay_payment_id ?? 'N/A'); ?><br>
                                <strong>Status:</strong> <?php echo e($payment->status ?? 'N/A'); ?>

                            </div>

                            <?php if($payoutMessage): ?>
                                <div class="alert alert-info"><?php echo e($payoutMessage); ?></div>
                            <?php endif; ?>

                            <?php if($payoutError): ?>
                                <div class="alert alert-danger"><?php echo e($payoutError); ?></div>
                            <?php endif; ?>

                            <div class="text-center">
                                <a href="<?php echo e(route('home')); ?>" class="btn btn-primary">Go to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/payment/success.blade.php ENDPATH**/ ?>