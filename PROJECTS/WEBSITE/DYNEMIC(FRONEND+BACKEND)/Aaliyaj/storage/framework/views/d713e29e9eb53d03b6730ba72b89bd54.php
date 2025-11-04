<div class="card border-0 shadow mb-4 p-3">
    <div class="s-body text-center mt-3">
        <?php if(Auth::user()->image != ''): ?>
            <img src="<?php echo e(asset('profile_pic/thumb/'.Auth::user()->image)); ?>" alt="avatar"  class="rounded-circle img-fluid profile-avatar" style="width: 150px;">
        <?php else: ?>
            <img src="data:image/png;base64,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" alt="avatar"  class="rounded-circle img-fluid profile-avatar" style="width: 5rem; height:5rem;">
        <?php endif; ?>
        <h5 class="mt-3 pb-0 user-name"><?php echo e(Auth::user()->name); ?></h5>
        <p class="text-muted mb-1 fs-6 user-designation"><?php echo e(Auth::user()->designation); ?></p>
        <div class="d-flex justify-content-center mb-2">
            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-primary change-pic-btn">Change Profile Picture</button>
        </div>
    </div>
</div>
<div class="card account-nav border-0 shadow mb-4 mb-lg-0">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush mobile-nav">
            <?php if(Auth::user()->role=='user'): ?>
                <li class="list-group-item d-flex justify-content-between p-3">
                    <a href="<?php echo e(route('account.profile')); ?>" class="nav-link">
                        <i class="fa fa-cog me-2"></i>
                        <span>Account Settings</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.myJobApplications')); ?>" class="nav-link">
                        <i class="fa fa-briefcase me-2"></i>
                        <span>Jobs Applied</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.savedJobs')); ?>" class="nav-link">
                        <i class="fa fa-heart me-2"></i>
                        <span>Saved Jobs</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.logout')); ?>" class="nav-link logout-link">
                        <i class="fa fa-sign-out me-2"></i>
                        <span>Log out</span>
                    </a>
                </li>
            <?php elseif(Auth::user()->role != 'user'): ?>
                <li class="list-group-item d-flex justify-content-between p-3">
                    <a href="<?php echo e(route('account.profile')); ?>" class="nav-link">
                        <i class="fa fa-cog me-2"></i>
                        <span>Account Settings</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.createJob')); ?>" class="nav-link">
                        <i class="fa fa-plus-circle me-2"></i>
                        <span>Post a Service</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.savedJobs')); ?>" class="nav-link">
                        <i class="fa fa-heart me-2"></i>
                        <span>Saved Services</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.myJobs')); ?>" class="nav-link">
                        <i class="fa fa-list me-2"></i>
                        <span>My Services</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.myJobApplications')); ?>" class="nav-link">
                        <i class="fa fa-briefcase me-2"></i>
                        <span>Services Applied</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.wallet')); ?>" class="nav-link">
                        <i class="fa fa-wallet me-2"></i>
                        <span>WALLET</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('bank-details.show')); ?>" class="nav-link">
                        <i class="fa fa-bank me-2"></i>
                        <span>BANK DETAILS</span>
                        <?php if(auth()->guard()->check()): ?>
                            <span class="badge bg-<?php echo e(auth()->user()->account_number ? 'success' : 'warning'); ?> ms-2">
                                <?php echo e(auth()->user()->account_number ? '✓' : '!'); ?>

                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.logout')); ?>" class="nav-link logout-link">
                        <i class="fa fa-sign-out me-2"></i>
                        <span>Log out</span>
                    </a>
                </li>
            <?php else: ?>
                <li class="list-group-item d-flex justify-content-between p-3">
                    <a href="<?php echo e(route('account.profile')); ?>" class="nav-link">
                        <i class="fa fa-cog me-2"></i>
                        <span>Account Settings</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.myJobApplications')); ?>" class="nav-link">
                        <i class="fa fa-briefcase me-2"></i>
                        <span>Jobs Applied</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.savedJobs')); ?>" class="nav-link">
                        <i class="fa fa-heart me-2"></i>
                        <span>Saved Jobs</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.wallet')); ?>" class="nav-link">
                        <i class="fa fa-wallet me-2"></i>
                        <span>WALLET</span>
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="<?php echo e(route('account.logout')); ?>" class="nav-link logout-link">
                        <i class="fa fa-sign-out me-2"></i>
                        <span>Log out</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>



<style>
@media (max-width: 767px) {
    .account-nav {
        display: none !important;
    }

    .mobile-nav {
        display: flex !important;
        flex-direction: column;
        gap: 10px;
        padding: 20px !important;
    }

    .mobile-nav .list-group-item {
        border: none !important;
        padding: 15px 20px !important;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        margin-bottom: 8px;
    }

    .mobile-nav .list-group-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    .mobile-nav .nav-link {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #495057;
        font-weight: 600;
        font-size: 16px;
        width: 100%;
        padding: 0;
    }

    .mobile-nav .nav-link i {
        font-size: 18px;
        color: #007bff;
        min-width: 24px;
    }

    .mobile-nav .nav-link span {
        flex: 1;
    }

    .mobile-nav .logout-link {
        color: #dc3545 !important;
    }

    .mobile-nav .logout-link i {
        color: #dc3545 !important;
    }

    .profile-avatar {
        width: 120px !important;
        height: 120px !important;
        border: 4px solid #007bff;
        box-shadow: 0 4px 16px rgba(0,123,255,0.3);
    }

    .user-name {
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #333 !important;
        margin-top: 15px !important;
    }

    .user-designation {
        font-size: 16px !important;
        color: #6c757d !important;
        font-weight: 500 !important;
    }

    .change-pic-btn {
        padding: 12px 24px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border-radius: 25px !important;
        background: linear-gradient(135deg, #007bff 0%, #6610f2 100%) !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(0,123,255,0.3) !important;
        transition: all 0.3s ease !important;
    }

    .change-pic-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,123,255,0.4) !important;
    }
}
</style>
<?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/front/account/sidebar.blade.php ENDPATH**/ ?>