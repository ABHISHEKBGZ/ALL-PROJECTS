 
<?php $__env->startSection('main'); ?>
    
            <section class="section-5 bg-2">
                <div class="container py-5">
                    <div class="row">
                        <div class="col">
                            <div aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('list.professional')); ?>" style="color:black;">Professionals</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
        <div class="row">
            
            <div class="col-lg-12">
                <?php echo $__env->make('front.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="card border-0 shadow mb-4">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">Users</h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Mobile</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    <?php if($users->isNotEmpty()): ?>
                                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                         <?php if($user->role == "workperson"): ?> 
                                            <tr class="active">
                                                <td> <?php echo e($user->id); ?></td>
                                                    <td>
                                                        <div class="job-name fw-500"><?php echo e($user->name); ?></div>
                                                    </td>
                                                    <?php if(!Auth::check()): ?>	
                                                    <td><a  href="<?php echo e(route('account.login')); ?>">Login to see</a></td>
                                                    <?php else: ?>
                                                    <td><?php echo e($user->email); ?></td>
                                                    <?php endif; ?>
                                                    <?php if(!Auth::check()): ?>	
                                                    <td><a  href="<?php echo e(route('account.login')); ?>">Login to see</a></td>
                                                    <?php else: ?>
                                                    <?php if(Auth::user()->role == 'creater'): ?>
                                                       <td><?php echo e($user->mobile); ?></td>
                                                    <?php else: ?>
                                                        <td>None</td>
                                                    <?php endif; ?>
                                                    <?php endif; ?>
                                                    <td style="font-size: 13px; color:rgb(138, 95, 170); ">PROFESSIONAL</td>
                                                    <td>
                                                        <?php if(!Auth::user()): ?>
                                                            <a  href="<?php echo e(route('list.jobs',$user->id)); ?>"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a>
                                                        <?php elseif(Auth::user()->role == 'admin' || Auth::user()->role == 'creater' ): ?>
                                                            <div class="action-dots">
                                                                <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li><a class="dropdown-item" href="<?php echo e(route('list.jobs',$user->id)); ?>"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a></li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="<?php echo e(route('admin.users.edit',$user->id)); ?>"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                                    </li>
                                                                    <li>
                                                                        <BUTTON class="dropdown-item" onclick="deleteUser(<?php echo e($user->id); ?>)"><i class="fa fa-trash" aria-hidden="true"></i> Delete
                                                                        </BUTTON>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        <?php else: ?>
                                                             <a  href="<?php echo e(route('list.jobs',$user->id)); ?>"><i class="fa fa-edit" aria-hidden="true"></i> See jobs</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5">You have Not Created Any Job.</td>
                                            </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div>
                            <?php echo e($users->links()); ?>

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
    function deleteUser(id ){
        if(confirm("Are you sure you want to delete?")){
            $.ajax({
                url: '<?php echo e(route("admin.users.destroy")); ?>',
                type: 'delete',
                data: {id: id},
                dataType: 'json',
                success: function(response){
                    window.location.href='<?php echo e(route("list.professional")); ?>'
                }
            });
        }
    }
 </script>
 
 <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/listprofessional.blade.php ENDPATH**/ ?>