<?php $__env->startSection('main'); ?>
<?php if(Auth::user()->role != 'user'): ?>   
    <section class="section-5 bg-2">
        <div class="container py-5">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="col-lg-9">
                    <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(Auth::user()->role == 'creater'): ?>
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body dashboard text-center">
                        <p class="h2"> Welcome Creator!!</p>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body dashboard text-center">
                        <p class="h2"> Welcome Administrator!!</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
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
 <?php $__env->stopSection(); ?>

 <?php $__env->startSection('customjs'); ?>
 
 <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>