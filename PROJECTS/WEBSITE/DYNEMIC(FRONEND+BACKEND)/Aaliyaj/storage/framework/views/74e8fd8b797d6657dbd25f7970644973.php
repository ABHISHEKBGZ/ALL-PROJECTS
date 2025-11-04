 <?php $__env->startSection('main'); ?>
     
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">

            <div class="row">
                <div class="col">
                    <div aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            
                            <li class="breadcrumb-item"><a href="<?php echo e(route('account.profile')); ?>" >Profile</a></li>
                            <li class="breadcrumb-item active"><a style="color:black;">Service Applied</a></li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                  <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                 <div class="card border-0 shadow mb-4 p-3">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">Services Applied</h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">Applied date</th>
                                        <th scope="col">Applicants</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    <?php if($jobApplications->isNotEmpty()): ?>
                                        <?php $__currentLoopData = $jobApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jobApplication): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                              <tr class="active">
                                                    <td>
                                                        <div class="job-name fw-500"><?php echo e($jobApplication->job->title); ?></div>
                                                        <div class="info1"><?php echo e($jobApplication->job->jobType->name); ?> .<?php echo e($jobApplication->job->location); ?></div>
                                                    </td>
                                                    <td><?php echo e(\Carbon\Carbon::parse($jobApplication->job->applied_date)->format('d M, Y')); ?></td>
                                                    <td><?php echo e($jobApplication->job->applications->count()); ?> Applications</td>
                                                    <td>
                                                        <?php if($jobApplication->job->status == 1): ?>
                                                            <div class="job-status text-capitalize">active</div>
                                                        <?php else: ?>
                                                             <div class="job-status text-capitalize">Block</div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="action-dots float-end">
                                                            <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="<?php echo e(route('checkout', $jobApplication->job_id)); ?>">
                                                                    <i class="fa fa-credit-card" aria-hidden="true"></i> PAY NOW
                                                                    </a>
                                                                </li>
                                                                <li><a class="dropdown-item" href="<?php echo e(route('jobDetail',$jobApplication->job_id)); ?>"> <i class="fa fa-eye" aria-hidden="true"></i> View</a></li>
                                                                <li><button class="dropdown-item"  onclick="removeJob(<?php echo e($jobApplication->id); ?>)"><i class="fa fa-trash" aria-hidden="true"></i> Remove</button></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5">Job Applications Not Found.</td>
                                            </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div>
                            <?php echo e($jobApplications->links()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

 <?php $__env->startSection('customjs'); ?>
 <script type="text/javascript">
    function removeJob(id){
        if(confirm("Are you sure you want to remove?")){
            $.ajax({
                url: '<?php echo e(route("account.removeJobs")); ?>',
                type: 'post',
                data: {id: id},
                dataType: 'json',
                success: function(response){
                    window.location.href='<?php echo e(route("account.myJobApplications")); ?>'
                }
            });
        }
    }
 </script>
 <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/account/job/my-job-applications.blade.php ENDPATH**/ ?>