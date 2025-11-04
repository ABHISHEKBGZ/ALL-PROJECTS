 

 <?php $__env->startSection('main'); ?>
     
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">

            <div class="row">
                <div class="col">
                    <div aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active"><a style="color:black;">My Services</a></li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                  <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                  <form action="" method="POST" id="editJobForm" name="editJobForm">
                    <div class="card border-0 shadow mb-4 ">
                        <div class="card-body card-form p-4">
                            <h3 class="fs-4 mb-1">Service Details</h3>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="" class="mb-2">Title<span class="req">*</span></label>
                                    <input value="<?php echo e($job->title); ?>" type="text" placeholder="Job Title"  id="title" name="title" class="form-control">
                                     <p></p>
                                </div>
                                <div class="col-md-6  mb-4">
                                    <label for="" class="mb-2">Category<span class="req">*</span></label>
                                    <select name="category" id="category" class="form-control">
                                        <option value="">Select a Category</option>
                                        <?php if($categories->isNotEmpty()): ?>
                                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option <?php echo e(($job->category_id == $category->id) ? 'selected' :''); ?> value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </select>
                                    <p></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="" class="mb-2">Job Nature<span class="req">*</span></label>
                                    <select class="form-select" id="jobType" name="jobType">
                                        <option value="">Select a Category</option>
                                         <?php if($jobTypes->isNotEmpty()): ?>
                                            <?php $__currentLoopData = $jobTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $JobType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option <?php echo e(($job->job_type_id == $JobType->id) ? 'selected' :''); ?>  value="<?php echo e($JobType->id); ?>"><?php echo e($JobType->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </select>
                                    <p></p>
                                </div>
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Salary</label>
                                    <input value="<?php echo e($job->salary); ?>" type="text" placeholder="Salary" id="salary" name="salary" class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Location<span class="req">*</span></label>
                                    <input value="<?php echo e($job->location); ?>" type="text" placeholder="location" id="location" name="location" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6  mb-4">
                                    <label for="" class="mb-2">Vacancy<span class="req">*</span></label>
                                    <input type="number" min="1" value="<?php echo e($job->vacancy); ?>" placeholder="Vacancy" id="vacancy" name="vacancy" class="form-control">
                                    <p></p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Description<span class="req">*</span></label>
                                <textarea class="textaria" name="description" id="description" cols="5" rows="5" placeholder="Description"><?php echo e($job->description); ?></textarea>
                                <p></p>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Benefits</label>
                                <textarea class="textaria" name="benefits" id="benefits" cols="5" rows="5" placeholder="Benefits"><?php echo e($job->benefits); ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Responsibility</label>
                                <textarea class="textaria" name="responsibility" id="responsibility" cols="5" rows="5" placeholder="Responsibility"><?php echo e($job->responsibility); ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Qualifications</label>
                                <textarea class="textaria" name="qualifications" id="qualifications" cols="5" rows="5" placeholder="Qualifications"><?php echo e($job->qualifications); ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Expriences<span class="req">*</span></label>
                                <select name="experience" id="experience" class="form-control">
                                    <option value="">Select a Category</option>
                                    <option value="0" <?php echo e(($job->experience == 0) ? 'selected' : ''); ?>>None</option>
                                    <option value="1" <?php echo e(($job->experience == 1) ? 'selected' : ''); ?>>1 Year</option>
                                    <option value="2" <?php echo e(($job->experience == 2) ? 'selected' : ''); ?>>2 Year</option>
                                    <option value="3" <?php echo e(($job->experience == 3) ? 'selected' : ''); ?>>3 Year</option>
                                    <option value="4" <?php echo e(($job->experience == 4) ? 'selected' : ''); ?>>4 Year</option>
                                    <option value="5" <?php echo e(($job->experience == 5) ? 'selected' : ''); ?>>5 Year</option>
                                    <option value="6" <?php echo e(($job->experience == 6) ? 'selected' : ''); ?>>6 Year</option>
                                    <option value="7" <?php echo e(($job->experience == 7) ? 'selected' : ''); ?>>7 Year</option>
                                    <option value="8" <?php echo e(($job->experience == 8) ? 'selected' : ''); ?>>8 Year</option>
                                    <option value="9" <?php echo e(($job->experience == 9) ? 'selected' : ''); ?>>9 Year</option>
                                    <option value="10" <?php echo e(($job->experience == 10) ? 'selected' : ''); ?>>10 Year</option>
                                    <option value="11" <?php echo e(($job->experience == '10+') ? 'selected' : ''); ?>>10 Year+</option>
                                </select>
                                <p></p>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Keyword</label>
                                <input value="<?php echo e($job->keywords); ?>" type="text" placeholder="keywords" id="keywords" name="keywords" class="form-control">
                            </div>
                            <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Account  Details</h3>
                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Account Holder Name:<span class="req">*</span></label>
                                    <input type="text" placeholder="Account holder" id="account_holder" name="account_holder" class="form-control" value="<?php echo e($user->account_holder); ?>">
                                </div>
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Account Number:</label>
                                    <input type="text" placeholder="Account number" id="account_number" name="account_number" class="form-control" value="<?php echo e($user->account_number); ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Bank Name:</label>
                                    <input type="text" placeholder="Bank Name" id="bank_name" name="bank_name" class="form-control" value="<?php echo e($user->bank_name); ?>">
                                    <p></p>
                                </div>
                                <div class="mb-4 col-md-6">
                                    <label for="" class="mb-2">Branch Code:</label>
                                    <input type="text" placeholder="Branch code" id="branch_code" name="branch_code" class="form-control" value="<?php echo e($user->branch_code); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="account_type" class="form-label">Account Type</label>
                                <select id="account_type" name="account_type" class="form-select" required>
                                    <option value="" disabled>Select Account Type</option>
                                    <option value="savings" <?php echo e(($user->account_type == 'savings') ? 'selected' : ''); ?>>Savings</option>
                                    <option value="checking" <?php echo e(($user->account_type == 'checking') ? 'selected' : ''); ?>>Checking</option>
                                    <option value="business" <?php echo e(($user->account_type == 'business') ? 'selected' : ''); ?>>Business</option>
                                </select>
                                <?php $__errorArgs = ['account_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div> 
                        <div class="card-footer  p-4">
                            <button type="submit" class="btn btn-primary">Update Job</button>
                        </div>               
                    </div>
                  </form>
            </div>
        </div>
    </div>
</section> 
<?php $__env->stopSection(); ?>

 <?php $__env->startSection('customjs'); ?>
<script type="text/javascript">
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("#editJobForm").submit(function(e){
    e.preventDefault();
    //$("button[type='submit']").prop('disabled',true);
   $("#editJobForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: '<?php echo e(route("account.updateJob",$job->id)); ?>',
        type: 'post',
        dataType:'json',
        data: $("#editJobForm").serializeArray(),
        success: function(response){
        //$("button[type='submit']").prop('disabled',false);
            if(response.status == true){
                  $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#category").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#jobType").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#vacancy").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#location").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                  $("#description").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                 $("#experience").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                 $("#company_name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                window.location.href='<?php echo e(route("account.myJobs")); ?>';
            }else{
                var errors = response.errors;

                if (errors.title){
                    $("#title").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.title)
                }else{
                   $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.category){
                    $("#category").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.category)
                }else{
                    $("#category").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.jobType){
                    $("#jobType").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.jobType)
                }else{
                    $("#jobType").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
                if (errors.vacancy){
                    $("#vacancy").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.vacancy)
                }else{
                    $("#vacancy").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
                if (errors.location){
                    $("#location").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.location)
                }else{
                    $("#location").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
                if (errors.description){
                    $("#description").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.description)
                }else{
                    $("#description").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
                
                if (errors.company_name){
                    $("#company_name").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.company_name)
                }else{
                    $("#company_name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }


            } 
        }

        });
    });    
});      
</script>
     
 <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/front/account/job/edit.blade.php ENDPATH**/ ?>