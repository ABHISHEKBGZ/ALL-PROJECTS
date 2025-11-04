<h1>Government Schemes</h1>
<ul>
    <?php $__currentLoopData = $schemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scheme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <strong><?php echo e($scheme->title); ?></strong><br>
            <?php echo e($scheme->description); ?><br>
            <em>Eligibility:</em> <?php echo e($scheme->eligibility); ?><br>
            <?php if($scheme->document): ?>
                <a href="<?php echo e(Storage::url($scheme->document)); ?>" target="_blank">View Document</a>
            <?php endif; ?>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/LARAVEL1/smart_village_portal/resources/views/user/schemes.blade.php ENDPATH**/ ?>