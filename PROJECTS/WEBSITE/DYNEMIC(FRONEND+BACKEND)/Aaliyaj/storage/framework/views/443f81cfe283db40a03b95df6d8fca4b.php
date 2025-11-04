<!DOCTYPE html>
  <html class="no-js" lang="en_AU">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Aaliyas | Find Best Jobs</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
    <meta name="HandheldFriendly" content="True" />
    <meta name="pinterest" content="nopin" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css" integrity="sha512-Fm8kRNVGCBZn0sPmwJbVXlqfJmPC13zRsMElZenX6v721g/H7OukJd8XzDEBRQ2FSATK8xNF9UYvzsCtUpfeJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/style.css')); ?>" />
      <style>
        a{
          color:rgb(68, 136, 232);
        }

        /* Bottom Navigation Styles */
        @media (max-width: 767px) {
            .mobile-bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #ffffff;
                border-top: 1px solid #e9ecef;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 10px 0;
                z-index: 1050;
            }

            .bottom-nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                color: #6c757d;
                font-size: 12px;
                font-weight: 500;
                transition: all 0.3s ease;
                padding: 5px;
                min-width: 60px;
            }

            .bottom-nav-item:hover,
            .bottom-nav-item.active {
                color: #007bff;
                transform: translateY(-2px);
            }

            .bottom-nav-item i {
                font-size: 18px;
                margin-bottom: 4px;
            }

            .bottom-nav-item span {
                font-size: 10px;
            }

            /* Adjust body padding to account for bottom nav */
            body {
                padding-bottom: 70px !important;
            }
        
        /* Floating Action Button Styles - Mobile Only */
        @media (max-width: 767px) {
            .mobile-fab {
                position: fixed;
                bottom: 90px;
                right: 20px;
                z-index: 1040;
            }

            .fab-main {
                width: 56px;
                height: 56px;
                border-radius: 50%;
                background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
                border: none;
                color: white;
                font-size: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(0,123,255,0.4);
                transition: all 0.3s ease;
                cursor: pointer;
                position: relative;
                z-index: 1041;
            }

            .fab-main:hover {
                transform: scale(1.1);
                box-shadow: 0 6px 16px rgba(0,123,255,0.5);
            }

            .fab-main.active {
                transform: rotate(45deg);
            }

            .fab-menu {
                position: absolute;
                bottom: 70px;
                right: 0;
                display: flex;
                flex-direction: column;
                gap: 10px;
                opacity: 0;
                visibility: hidden;
                transform: translateY(20px);
                transition: all 0.3s ease;
            }

            .fab-menu.active {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .fab-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                background: white;
                color: #495057;
                text-decoration: none;
                border-radius: 25px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.15);
                font-size: 14px;
                font-weight: 500;
                white-space: nowrap;
                transition: all 0.3s ease;
                min-width: 140px;
                justify-content: flex-start;
            }

            .fab-item:hover {
                transform: translateX(-5px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                color: #007bff;
            }

            .fab-item i {
                font-size: 16px;
                min-width: 16px;
            }

            .fab-item.logout {
                color: #dc3545;
            }

            .fab-item.logout:hover {
                color: #dc3545;
                background: #f8d7da;
            }
        }
    }
        /* Hide FAB on desktop/laptop screens (768px and wider) */
        @media (min-width: 800px) {
            .mobile-fab {
                display: none !important;
            }
            .mobile-bottom-nav{
                display: none !important;
            }
        }
      </style>
  <body data-instant-intensity="mousedown">
    <header>
      <nav class="navbar navbar-expand-lg navbar-light bg-white shadow ">
        <div class="container header-container">
          <div class="logo">
              <?php if(!Auth::check()): ?>
                <div class="logo-icon  m-2">
                      <i class="fas fa-hands-helping"></i>
                </div>
              <?php elseif(Auth::check()): ?>
                <a href="<?php echo e(route('account.profile')); ?>">
                  <div class="logo-icon  m-2">
                    <?php if(Auth::user()->image != ''): ?>
                      <img src="<?php echo e(asset('profile_pic/thumb/'.Auth::user()->image)); ?>" alt="avatar"  class="rounded-circle img-fluid" style="width: 150px;">
                    <?php else: ?>
                      <img src="data:image/png;base64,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" alt="avatar"  class="rounded-circle img-fluid" style="width: 2.9rem; height:2.9rem;">
                    <?php endif; ?>
                  </div>
                </a>
              <?php endif; ?>
              <a class="navbar-brand" href="<?php echo e(route('home')); ?>">Aaliyas</a>
          </div>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <nav>
              <ul class="mx-5">
                <li  class="nav-item"><a  href="<?php echo e(route('home')); ?>">Home</a></li>
                <li  class="nav-item"><a href="<?php echo e(route('jobs')); ?>">Find Services</a></li>
                <li  class="nav-item"><a href="<?php echo e(route('list.professional')); ?>">Professionals</a></li>
                <li  class="nav-item"><a href="#">How It Works</a></li>
                <li  class="nav-item"><a href="<?php echo e(route('contact.form')); ?>">Contact</a></li>
              </ul>
            </nav>
            <div class="header-buttons" style="margin-left:50px;">
              <?php if(!Auth::check()): ?>	
                  <a  class="btn btn-outline" href="<?php echo e(route('account.login')); ?>" type="submit"><i class="fas fa-sign-in-alt"></i>Login</a>
              <?php else: ?>
                  <?php if(Auth::user()->role == 'admin'): ?>
                        <a class="btn btn-outline" href="<?php echo e(route('admin.dashboard')); ?>" type="submit">Admin</a>
                  <?php else: ?>
                      <?php if(Auth::user()->role == 'creater'): ?>
                          <a class="btn btn-outline" href="<?php echo e(route('admin.dashboard')); ?>" type="submit">Creator</a>
                      <?php endif; ?>  
                  <?php endif; ?>
                  <a class="btn btn-outline" href="<?php echo e(route('home')); ?>" type="submit">Home</a>
              <?php endif; ?>		
              <?php if(!Auth::check()): ?>
                <a class="btn btn-primary" href="<?php echo e(route('account.registration')); ?>"><i class="fas fa-user-plus"></i> Register</a>
              <?php elseif(Auth::user()->role == 'admin'): ?>
              <?php elseif(Auth::user()->role == 'creater'): ?>
              <?php elseif(Auth::user()->role == 'workperson'): ?>
                <a class="btn btn-primary" href="<?php echo e(route('account.createJob')); ?>" type="submit">Post a Job</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </nav>
    </header>
  <?php echo $__env->yieldContent('main'); ?>
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="profilePicForm" name="profilePicForm" action="" method="POST" >
              <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label">Profile Image</label>
                  <input type="file" class="form-control" id="image"  name="image">
                  <p class="text-danger" id="image-error "></p>
              </div>
              <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary mx-3">Update</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- Bottom Navigation for Mobile -->
  <nav class="mobile-bottom-nav">
      <a href="<?php echo e(route('home')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
          <i class="fa fa-home"></i>
          <span>Home</span>
      </a>
      <a href="<?php echo e(route('jobs')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('jobs') ? 'active' : ''); ?>">
          <i class="fa fa-search"></i>
          <span>Services</span>
      </a>
      <a href="<?php echo e(route('list.professional')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('list.professional') ? 'active' : ''); ?>">
          <i class="fa fa-users"></i>
          <span>Professionals</span>
      </a>
      <?php if(Auth::check()): ?>
      <a href="<?php echo e(route('account.profile')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('account.profile') ? 'active' : ''); ?>">
          <i class="fa fa-user"></i>
          <span>Account</span>
      </a>
      <?php else: ?>
      <a href="<?php echo e(route('contact.form')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('contact.form') ? 'active' : ''); ?>">
          <i class="fa fa-envelope"></i>
          <span>Contact</span>
      </a>
      <?php endif; ?>
  </nav>

  <?php if(Auth::check()): ?>
  <!-- Floating Action Button for Mobile -->
  <div class="mobile-fab">
      <button class="fab-main" id="fab-main">
          <i class="fa fa-plus"></i>
      </button>
      <div class="fab-menu" id="fab-menu">
          <?php if(Auth::user()->role == 'user'): ?>
              <a href="<?php echo e(route('account.myJobApplications')); ?>" class="fab-item">
                  <i class="fa fa-briefcase"></i>
                  <span>Jobs Applied</span>
              </a>
              <a href="<?php echo e(route('account.savedJobs')); ?>" class="fab-item">
                  <i class="fa fa-heart"></i>
                  <span>Saved Jobs</span>
              </a>
          <?php else: ?>
              <a href="<?php echo e(route('account.createJob')); ?>" class="fab-item">
                  <i class="fa fa-plus-circle"></i>
                  <span>Post Service</span>
              </a>
              <a href="<?php echo e(route('account.myJobs')); ?>" class="fab-item">
                  <i class="fa fa-list"></i>
                  <span>My Services</span>
              </a>
              <a href="<?php echo e(route('account.myJobApplications')); ?>" class="fab-item">
                  <i class="fa fa-briefcase"></i>
                  <span>Applied</span>
              </a>
              <a href="<?php echo e(route('account.savedJobs')); ?>" class="fab-item">
                  <i class="fa fa-heart"></i>
                  <span>Saved</span>
              </a>
                <a href="<?php echo e(route('account.wallet')); ?>" class="fab-item">
                    <i class="fa fa-wallet"></i>
                    <span>Wallet</span>
                </a>
              <a href="<?php echo e(route('bank-details.show')); ?>" class="fab-item">
                  <i class="fa fa-bank"></i>
                  <span>Bank Details</span>
              </a>
          <?php endif; ?>
          <a href="<?php echo e(route('account.profile')); ?>" class="fab-item">
              <i class="fa fa-cog"></i>
              <span>Settings</span>
          </a>
          <a href="<?php echo e(route('account.logout')); ?>" class="fab-item logout">
              <i class="fa fa-sign-out"></i>
              <span>Logout</span>
          </a>
      </div>
  </div>
  <?php endif; ?>

  <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Khojmitra</h3>
                    <p>Connecting skilled professionals with local customers for reliable and convenient services.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Electrical Services</a></li>
                        <li><a href="#">Auto Mechanics</a></li>
                        <li><a href="#">Plumbing</a></li>
                        <li><a href="#">Painting</a></li>
                        <li><a href="#">Carpentry</a></li>
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>For Professionals</h3>
                    <ul>
                        <li><a href="#">Join as Professional</a></li>
                        <li><a href="<?php echo e(route('list.professional')); ?>">Professionals</a></li>
                        <li><a href="#">Service Areas</a></li>
                        <li><a href="#">Resources</a></li>
                        <li><a href="<?php echo e(route('contact.form')); ?>">Contact</a></li>
                        <li><a href="<?php echo e(route('complaint.form')); ?>">Complaint</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Service Street, City</li>
                        <li><i class="fas fa-phone"></i> (+91) 8872XXXXXX</li>
                        <li><i class="fas fa-envelope"></i> aalayajcare@gmail.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 10AM-05PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Khojmitra. All rights reserved. | Designed with <i class="fas fa-heart" style="color:#f97316;"></i> for Local Communities</p>
            </div>
        </div>
  </footer>


  <script src="<?php echo e(asset('assets/js/jquery-3.6.0.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/bootstrap.bundle.5.1.3.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/instantpages.5.1.0.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/lazyload.17.6.0.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js" integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>

<script>
$('.textaria').trumbowyg();

   $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

    // Floating Action Button functionality
    $('#fab-main').on('click', function() {
        $(this).toggleClass('active');
        $('#fab-menu').toggleClass('active');
    });

    // Close FAB menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.mobile-fab').length) {
            $('#fab-main').removeClass('active');
            $('#fab-menu').removeClass('active');
        }
    });

$("#profilePi").submit(function(e) {
      e.preventDefault();
});

$("#profilePicForm").submit(function(e) {
      e.preventDefault();

      var formData = new FormData(this);

      $.ajax({
        url: '<?php echo e(route("account.updateProfilePic")); ?>',
        type: 'post',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(response){
          if(response.status == false){
            var errors = response.errors;
            if(errors.image){
              $("#image-error").html(errors.image)
            }
          }else{
            window.location.href = '<?php echo e(url()->current()); ?>';
          }
        }
      });
});
</script>
<?php echo $__env->yieldContent('customjs'); ?>
</body>
</html><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/front/layouts/app.blade.php ENDPATH**/ ?>