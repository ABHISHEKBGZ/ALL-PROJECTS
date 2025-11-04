 <?php $__env->startSection('main'); ?>
     
<section class="section-4 bg-2">    
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <div aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('jobs')); ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                    </ol>
                </div>
            </div>
        </div> 
    </div>
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-lg-8 col-md-12">
                <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                
                                <div class="jobs_conetent">
                                    <a href="#" style="color:black;">
                                        <h4><?php echo e($job->title); ?></h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location">
                                            <p> <i class="fa fa-map-marker"></i> <?php echo e($job->location); ?></p>
                                        </div>
                                        <div class="location">
                                            <p> <i class="fa fa-clock-o"></i> <?php echo e($job->jobType->name); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="jobs_right">
                                <div class="apply_now">
                                    <a class="heart_mark" onclick="saveJob( <?php echo e($job->id); ?> )" href="javascript:void(0);"> <i class="fa fa-heart-o" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <div class="single_wrap">
                            <h4>Job description</h4>
                            <?php if(!empty(($job->description))): ?>
                                <p><?php echo nl2br($job->description); ?></p>
                            <?php endif; ?>
                        </div>
                            <?php if(!empty(($job->responsibility))): ?>
                            <div class="single_wrap">
                            <h4>Responsibility</h4>
                                <p> <?php echo nl2br($job->responsibility); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if(!empty(($job->qualifications))): ?>
                            <div class="single_wrap">
                                <h4>Qualifications</h4>
                                <p><?php echo nl2br($job->qualifications); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if(!empty(($job->benefits))): ?>
                            <div class="single_wrap">
                                <h4>Benefits</h4>
                                <p><?php echo nl2br($job->benefits); ?></p>
                            </div>
                            <?php endif; ?>
                        <div class="border-bottom"></div>
                        <div class="pt-3 text-end">
                            <?php if(Auth::check()): ?>
                                <a  onclick="saveJob( <?php echo e($job->id); ?> )" class="btn btn-secondary">Save</a>
                            <?php else: ?>
                                <a href="javascript:void(0);" class="btn btn-secondary disabled">Login to Save</a>
                            <?php endif; ?>
                            <?php if(Auth::check()): ?>
                                <button  onclick="applyJob( <?php echo e($job->id); ?> )" class="btn btn-primary">Apply</button>
                            <?php else: ?>
                                <a href="javascript:void(0);" class="btn btn-primary disabled">Login to Apply</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if(Auth::user()): ?>
                    <?php if(Auth::user()->id == $job->user_id): ?>
                        <div class="card shadow border-0 mt-4">
                            <div class="job_details_header">
                                <div class="single_jobs white-bg d-flex justify-content-between">
                                    <div class="jobs_left d-flex align-items-center">
                                        <div class="jobs_conetent">
                                                <h4>Applicants</h4>
                                        </div>
                                    </div>
                                    <div class="jobs_right">
                                    </div>
                                </div>
                            </div>
                            <div class="descript_wrap white-bg">
                            <div class="applicants-list">
                                <?php if($applications->isNotEmpty()): ?>
                                    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="applicant-item">
                                            <h5><?php echo e($application->user->name); ?></h5>
                                            <p><strong>Email:</strong> <?php echo e($application->user->email); ?></p>
                                            <p><strong>Mobile:</strong> <?php echo e($application->user->mobile); ?></p>
                                            <p><strong>Applied Date:</strong> <?php echo e(\Carbon\Carbon::parse($application->applied_date)->format('d M, Y')); ?></p>
                                            <p><strong>Status:</strong>
                                                <select name="" id="">
                                                    <option value="0" <?php echo e(($application->job->status == 0) ? 'selected' : ''); ?>>block</option>
                                                    <option value="1" <?php echo e(($application->job->status == 1) ? 'selected' : ''); ?>>Active</option>
                                                </select>
                                            </p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="applicant-item">
                                        <p>Applicants not found.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <table class="table table-striped">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                    </tr>
                                    <?php if($applications->isNotEmpty()): ?>
                                        <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($application->user->name); ?></td>
                                                <td><?php echo e($application->user->email); ?></td>
                                                <td><?php echo e($application->user->mobile); ?></td>
                                                <td>
                                                    <?php echo e(\Carbon\Carbon::parse($application->applied_date)->format('d M, Y')); ?>

                                                </td>
                                                <td>
                                                    <select name="" id="">
                                                        <option value="0" <?php echo e(($application->job->status == 0) ? 'selected' : ''); ?>>block</option>
                                                        <option value="1" <?php echo e(($application->job->status == 1) ? 'selected' : ''); ?>>Active</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3">Applicants not found.</td>
                                            </tr>
                                    <?php endif; ?>
                            </table>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summery</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Serving From: <span><?php echo e(\Carbon\Carbon::parse($job->created_at )->format('d M, Y')); ?></span></li>
                                <li>Vacancy: <span><?php echo e($job->vacancy); ?></span></li>
                               
                                 <?php if(!empty(($job->salary))): ?>
                                      <li>Cost: <span><?php echo e($job->salary); ?></span></li>
                                <?php endif; ?>
                              
                                 <?php if(!empty(($job->location))): ?>
                                          <li>Location: <span><?php echo e($job->location); ?></span></li>
                                <?php endif; ?>
                                <li>Service Timing: <span><?php echo e($job->jobType->name); ?></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Workperson Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span><?php echo e($job->user->name); ?></span></li>
                                   <?php if($categories): ?>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li value="<?php echo e($category->id); ?>">Profession: <span><?php echo e($category->name); ?></span></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                           <li>Office location: <span><?php echo e($job->user->location); ?></span></li>
                                        <li>Official Email: <span><?php echo e($job->user->email); ?></span></li>
                                 <?php if(!empty(($job->company_website))): ?>
                                         <li>Webite: <span><a href="<?php echo e($job->company_website); ?>"><?php echo e($job->company_website); ?></a></span></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 <?php $__env->stopSection(); ?>

 <?php $__env->startSection('customCss'); ?>
<style>
    @media (max-width: 767px) {
        .job_details_area .row {
            display: flex;
            flex-direction: column;
        }
        .job_details_area .col-lg-8 {
            order: 2;
            padding-left: 10px;
            padding-right: 10px;
        }
        .job_details_area .col-lg-4 {
            order: 1;
            padding-left: 10px;
            padding-right: 10px;
        }
        .job_details_header .single_jobs {
            flex-direction: column;
            align-items: flex-start !important;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .job_details_header .jobs_left {
            margin-bottom: 25px;
            width: 100%;
        }
        .job_details_header .jobs_right {
            align-self: flex-end;
            width: 100%;
            text-align: center;
        }
        .descript_wrap {
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .job_sumary {
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .job_content ul li {
            font-size: 18px;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .job_content ul li:last-child {
            border-bottom: none;
        }
        .pt-3.text-end {
            text-align: center !important;
            padding-top: 25px !important;
        }
        .pt-3.text-end .btn {
            width: 100%;
            margin-bottom: 15px;
            padding: 15px;
            font-size: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .breadcrumb {
            margin-bottom: 25px;
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a {
            font-size: 18px;
            padding: 10px 0;
            color: #007bff;
        }
        .table {
            display: none;
        }
        .applicants-list {
            display: block;
        }
        .applicants-list .applicant-item {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 4px solid #007bff;
        }
        .applicant-item h5 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        .applicant-item p {
            margin-bottom: 5px;
            font-size: 14px;
        }
        .card {
            margin-bottom: 25px;
            border: none;
        }
        .single_wrap h4 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
        }
        .single_wrap p {
            font-size: 16px;
            line-height: 1.7;
        }
        .summery_header h3 {
            font-size: 24px;
            color: #333;
        }
        .apply_now {
            margin-top: 15px;
        }
        .heart_mark {
            font-size: 28px;
            padding: 12px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .jobs_conetent h4 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .links_locat {
            margin-bottom: 15px;
        }
        .links_locat .location {
            margin-bottom: 8px;
        }
        .links_locat .location p {
            font-size: 16px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customjs'); ?>
 <script type="text/javascript">
    function applyJob(id){
        if(confirm("Are you sure want to apply on this job?")){
            $.ajax({
                url: '<?php echo e(route("applyJob")); ?>',
                type: 'post',
                data: {id:id},
                dataType: 'json',
                success: function(response){
                    window.location.href="<?php echo e(url()->current()); ?>";
                }

            });
        }

        }

    function saveJob(id){
            $.ajax({
                url: '<?php echo e(route("saveJob")); ?>',
                type: 'post',
                data: {id:id},
                dataType: 'json',
                success: function(response){
                    window.location.href="<?php echo e(url()->current()); ?>";
                }

            });
     }
</script>
 <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/jobDetail.blade.php ENDPATH**/ ?>