<?php $__env->startSection('main'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-black">
                    <h5 class="mb-0 p-3">Add Bank Details</h5>
                </div>
                <div class="card-body">
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('bank-details.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" name="account_holder" class="form-control" 
                                   value="<?php echo e(old('account_holder')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control" 
                                   value="<?php echo e(old('account_number')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" 
                                   value="<?php echo e(old('bank_name')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ifsc Code</label>
                            <input type="text" name="branch_code" class="form-control" 
                                   value="<?php echo e(old('branch_code')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                            <select name="account_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="savings" <?php if(old('account_type') == 'savings'): echo 'selected'; endif; ?>>Savings</option>
                                <option value="checking" <?php if(old('account_type') == 'checking'): echo 'selected'; endif; ?>>Checking</option>
                                <option value="business" <?php if(old('account_type') == 'business'): echo 'selected'; endif; ?>>Business</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                Save Bank Details
                            </button>
                            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/bank-details/create.blade.php ENDPATH**/ ?>