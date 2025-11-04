 <?php if(Auth::user()->role != 'user'): ?>
    <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
        <div class="card-body p-0">
            <ul class="list-group list-group-flush ">
                <?php if(Auth::user()->role == 'creater'): ?>
                    <li class="list-group-item d-flex justify-content-between p-3">
                        <a href="<?php echo e(route('admin.users')); ?>">Users</a>
                    </li>
                <?php elseif(Auth::user()->role != 'creater'): ?>
                <?php endif; ?>
                
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('admin.jobs')); ?>">Jobs</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('admin.jobApplications')); ?>">Job Applications</a>
                </li>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role == 'admin' || auth()->user()->role == 'creater'): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="<?php echo e(route('admin.contacts')); ?>" >View CONTACT</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="<?php echo e(route('admin.complaints')); ?>" >View Complaint</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="<?php echo e(route('admin.Review')); ?>" >View Review</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3"> 
                        <a href="<?php echo e(route('admin.Query')); ?>" >View Query</a>
                    </li>
                    <?php endif; ?>
                <?php endif; ?>  
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.logout')); ?>">Log out</a>
                </li>                                                        
            </ul>
        </div>
    </div>
<?php else: ?>
    <div class="col-lg-12">
            <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="card border-0 shadow mb-4">
            <div class="card-body dashboard text-center">
                <p class="h2"> USER NOT ALLOWED!!</p>
            </div>
        </div>
    </div>
<?php endif; ?>
    <?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/admin/sidebar.blade.php ENDPATH**/ ?>