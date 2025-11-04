<?php if(Session::has('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <?php echo e(Session::get('success')); ?>

  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<?php endif; ?>
<?php if(Session::has('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
   <?php echo e(Session::get('error')); ?>

  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<?php endif; ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/message.blade.php ENDPATH**/ ?>