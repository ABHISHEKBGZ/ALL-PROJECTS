<?php $__env->startSection('main'); ?>
<section class="section-5 bg-2">
<div class="row my-3">
 <div class="row">
    <div class="col">
        <div aria-label="breadcrumb" class=" rounded-3 p-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('account.profile')); ?>" >Profile</a></li>
                <li class="breadcrumb-item active"><a style="color:black;">Bank Detail</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="col-11 m-2">
     <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card">
        <div class="card-header bg-primary text-black">
            <h5 class="mb-0 p-3">Bank Details</h5>
        </div>
        <div class="card-body">
            <?php if($details): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Account Holder:</strong>
                        <p><?php echo e($details['account_holder']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Account Number:</strong>
                        <p><?php echo e($details['account_number']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Bank Name:</strong>
                        <p><?php echo e($details['bank_name']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Branch Code:</strong>
                        <p><?php echo e($details['branch_code']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Account Type:</strong>
                        <p><?php echo e(ucfirst($details['account_type'])); ?></p>
                    </div>
                </div>
                
                <?php if($details): ?>
    <!-- ... existing show code ... -->
                <div class="mt-3">
                    <a href="<?php echo e(route('bank-details.edit')); ?>" class="btn btn-outline-primary">
                        Edit Details
                    </a>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-warning">
                    No bank details found. 
                   <a href="<?php echo e(route('bank-details.create')); ?>" class="btn btn-primary">
                        <i class="bi bi-bank"></i> Add Bank Details
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/bank-details/show.blade.php ENDPATH**/ ?>