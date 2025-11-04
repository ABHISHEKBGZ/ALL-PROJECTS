<?php $__env->startSection('main'); ?>

<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <div aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li class="breadcrumb-item active" ><a href="<?php echo e(route('account.profile')); ?>" style="color:black;">Account Settings</a></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                <?php echo $__env->make('front.account.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="col-lg-9">
                
                  <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div id="profile-tab" class="tab-content active">
                    <div class="card border-0 shadow mb-4">
                        <form action="" method="post" id="userForm" name="userForm">
                            <div class="card-body  p-4">
                                <h3 class="fs-4 mb-1">My Profile</h3>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Name*</label>
                                    <input type="text" name="name" id="name" placeholder="Enter Name" class="form-control"  value="<?php echo e($user->name); ?>">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Email*</label>
                                    <input type="text" name="email" id="email" placeholder="Enter Email" class="form-control" value="<?php echo e($user->email); ?>">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Designation</label>
                                    <input type="text" name="designation" placeholder="Designation" class="form-control"  value="<?php echo e($user->designation); ?>">
                                     <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Mobile</label>
                                    <input type="text" name="mobile" placeholder="Mobile" class="form-control" value="<?php echo e($user->mobile); ?>">
                                     <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">LOCATION</label>
                                    <input type="text" name="location" placeholder="location" class="form-control" value="<?php echo e($user->location); ?>">
                                     <p></p>
                                </div>
                            </div>
                            <div class="card-footer  p-4">
                                <button type="submit" class="btn btn-primary" id="profileSubmitBtn">
                                    <span class="btn-text">Update</span>
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div id="password-tab" class="tab-content">
                    <form action="" method="post" id="changePasswordForm">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body p-4">
                                <h3 class="fs-4 mb-1">Change Password</h3>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Old Password*</label>
                                    <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">New Password*</label>
                                    <input type="password" name="new_password" id="new_password" placeholder="New Password" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Confirm Password*</label>
                                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control">
                                    <p></p>
                                </div>
                            </div>
                            <div class="card-footer  p-4">
                                <button type="submit" class="btn btn-primary" id="passwordSubmitBtn">
                                    <span class="btn-text">Update</span>
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customCss'); ?>
<style>
    @media (max-width: 767px) {
        .section-5 {
            padding: 20px 0;
        }
        .container.py-5 {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
        .row {
            display: flex;
            flex-direction: column;
        }
        .col-lg-3, .col-lg-9 {
            width: 100%;
            padding-left: 15px;
            padding-right: 15px;
        }
        .breadcrumb {
            margin-bottom: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
        }
        .breadcrumb-item a {
            font-size: 16px;
            color: #007bff;
            font-weight: 500;
        }
        .breadcrumb-item.active a {
            color: #333;
        }
        .card {
            margin-bottom: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            border: none;
            overflow: hidden;
        }
        .card-body {
            padding: 30px !important;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }
        .card-footer {
            padding: 30px !important;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-top: 2px solid #dee2e6;
        }
        .card h3 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
            text-align: center;
            position: relative;
        }
        .card h3::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #007bff, #6610f2);
            border-radius: 2px;
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        .form-control {
            padding: 18px 20px;
            font-size: 16px;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            background: #fff;
            transition: all 0.3s ease;
            margin-bottom: 5px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.15);
            transform: translateY(-2px);
        }
        .form-control::placeholder {
            color: #adb5bd;
            font-style: italic;
        }
        label {
            font-size: 16px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
            display: block;
            position: relative;
        }
        label::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 30px;
            height: 2px;
            background: linear-gradient(90deg, #007bff, #6610f2);
            border-radius: 1px;
        }
        .btn-primary {
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            width: 100%;
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,123,255,0.4);
        }
        .invalid-feedback {
            font-size: 14px;
            margin-top: 8px;
            color: #dc3545;
            font-weight: 500;
        }
        .account-nav {
            display: none;
        }
        .mobile-tabs {
            display: flex;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }
        .mobile-tabs .tab-btn {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s ease;
            position: relative;
        }
        .mobile-tabs .tab-btn.active {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: #fff;
        }
        .mobile-tabs .tab-btn:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 60%;
            background: #dee2e6;
        }
        .tab-content {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
        .tab-content.active {
            display: block;
            opacity: 1;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customjs'); ?>
<script type="text/javascript">
function showTab(tabName) {
    // Hide all tab contents with fade out
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => content.classList.remove('active'));

    // Remove active class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => button.classList.remove('active'));

    // Show selected tab content with fade in
    setTimeout(() => {
        document.getElementById(tabName + '-tab').classList.add('active');
    }, 150); // Delay to allow fade out

    // Add active class to clicked button
    event.target.classList.add('active');
}
$("#userForm").submit(function(e){
    e.preventDefault();

    // Show loading state
    $("#profileSubmitBtn .btn-text").text('Updating...');
    $("#profileSubmitBtn .spinner-border").removeClass('d-none');
    $("#profileSubmitBtn").prop('disabled', true);

    $.ajax({
        url: '<?php echo e(route("account.updateProfile")); ?>',
        type: 'put',
        dataType:'json',
        data: $("#userForm").serializeArray(),
        success: function(response){
            // Hide loading state
            $("#profileSubmitBtn .btn-text").text('Update');
            $("#profileSubmitBtn .spinner-border").addClass('d-none');
            $("#profileSubmitBtn").prop('disabled', false);

            if(response.status == true){
                 $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                $("#email").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                window.location.href="<?php echo e(route('account.profile')); ?>";
            }else{
                var errors = response.errors;

                if (errors.name){
                    $("#name").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.name)
                }else{
                   $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.email){
                    $("#email").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.email)
                }else{
                    $("#email").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
            }
        },
        error: function(){
            // Hide loading state on error
            $("#profileSubmitBtn .btn-text").text('Update');
            $("#profileSubmitBtn .spinner-border").addClass('d-none');
            $("#profileSubmitBtn").prop('disabled', false);
        }

    });
});



$("#changePasswordForm").submit(function(e){
    e.preventDefault();

    // Show loading state
    $("#passwordSubmitBtn .btn-text").text('Updating...');
    $("#passwordSubmitBtn .spinner-border").removeClass('d-none');
    $("#passwordSubmitBtn").prop('disabled', true);

    $.ajax({
        url: '<?php echo e(route("account.updatePassword")); ?>',
        type: 'post',
        dataType:'json',
        data: $("#changePasswordForm").serializeArray(),
        success: function(response){
            // Hide loading state
            $("#passwordSubmitBtn .btn-text").text('Update');
            $("#passwordSubmitBtn .spinner-border").addClass('d-none');
            $("#passwordSubmitBtn").prop('disabled', false);

            if(response.status == true){
                 $("#old_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                $("#new_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                $("#confirm_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')

                window.location.href="<?php echo e(route('account.profile')); ?>";
            }else{
                var errors = response.errors;

                if (errors.old_password){
                    $("#old_password").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.old_password)
                }else{
                   $("#old_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.new_password){
                    $("#new_password").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.new_password)
                }else{
                    $("#new_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }

                if (errors.confirm_password){
                    $("#confirm_password").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback')
                    .html(errors.confirm_password)
                }else{
                    $("#confirm_password").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('')
                }
            }
        },
        error: function(){
            // Hide loading state on error
            $("#passwordSubmitBtn .btn-text").text('Update');
            $("#passwordSubmitBtn .spinner-border").addClass('d-none');
            $("#passwordSubmitBtn").prop('disabled', false);
        }

    });
});
</script>
     
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/account/profile.blade.php ENDPATH**/ ?>