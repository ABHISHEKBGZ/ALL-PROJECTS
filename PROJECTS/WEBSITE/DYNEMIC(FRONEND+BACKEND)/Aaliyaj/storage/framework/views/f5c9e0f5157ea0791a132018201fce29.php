 

<?php $__env->startSection('main'); ?>
 
 <section class="container-fluid py-5 bg-secondary">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center font-b">ALL TYPE OF  <br> FAQ?</h2>
                    <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Reiciendis, quos ea.</p>
                     

                    <div class="accordion" id="accordionExample">

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="collapseOne">
                                  1. IF YOUR QUERY IS NOT FOUND GIVE SUGGESTION
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" >
                                <div class="accordion-body p-4">
                                <?php if(session('success')): ?>
                                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                                <?php endif; ?>
                                    <form method="POST" action="<?php echo e(route('Query.submit')); ?>" class="m-3">
                                    <?php echo csrf_field(); ?>
                                    <div class="mb-3">
                                        <?php if(!Auth::check()): ?>	
                                            <label>Name</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" style="display:none;">
                                        <?php else: ?>
                                            <label style="display:none;">Name</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo e($user->name); ?>" style="display:none;">
                                        <?php endif; ?>
                                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="text-danger" ><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="mb-3">
                                        <?php if(!Auth::check()): ?>
                                            <label>Email</label>
                                            <input type="text" name="email" class="form-control" value="<?php echo e(old('name')); ?>">
                                        <?php else: ?>
                                            <label style="display:none;">Email</label>
                                            <input type="text" name="email" class="form-control" value="<?php echo e($user->email); ?>" style="display:none;">
                                        <?php endif; ?>
                                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="text-danger"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label>Subject</label>
                                        <input type="text" name="subject" class="form-control" value="<?php echo e(old('subject')); ?>">
                                        <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="text-danger"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label>Message</label>
                                        <textarea name="message" class="form-control"><?php echo e(old('message')); ?></textarea>
                                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="text-danger"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <button type="submit" class="btn btn-primary mb-5">Send Feedback</button>
                                </form>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="true" aria-controls="collapseOne">
                                  2. What is website development?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse " >
                                <div class="accordion-body">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Commodi, cum aut facilis eos vero soluta quam. Vitae soluta obcaecati consequatur labore excepturi, molestiae tempora voluptatem tenetur hic nisi aliquam sit voluptas eum a aut cupiditate perspiciatis error? Commodi quia delectus ratione.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="true" aria-controls="collapseOne">
                                  2. What is website development?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse " >
                                <div class="accordion-body">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Commodi, cum aut facilis eos vero soluta quam. Vitae soluta obcaecati consequatur labore excepturi, molestiae tempora voluptatem tenetur hic nisi aliquam sit voluptas eum a aut cupiditate perspiciatis error? Commodi quia delectus ratione.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="true" aria-controls="collapseOne">
                                  2. What is website development?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse " >
                                <div class="accordion-body">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Commodi, cum aut facilis eos vero soluta quam. Vitae soluta obcaecati consequatur labore excepturi, molestiae tempora voluptatem tenetur hic nisi aliquam sit voluptas eum a aut cupiditate perspiciatis error? Commodi quia delectus ratione.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="true" aria-controls="collapseOne">
                                  2. What is website development?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse " >
                                <div class="accordion-body">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Commodi, cum aut facilis eos vero soluta quam. Vitae soluta obcaecati consequatur labore excepturi, molestiae tempora voluptatem tenetur hic nisi aliquam sit voluptas eum a aut cupiditate perspiciatis error? Commodi quia delectus ratione.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3" >
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="true" aria-controls="collapseOne">
                                  3. What is website development?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse " >
                                <div class="accordion-body">
                                  Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quisquam ipsum ex, numquam, illo voluptatum magnam natus aliquid fuga provident at quo dolorem aut sunt deserunt excepturi eveniet impedit dolores, sit sequi est quam. Illum explicabo reprehenderit fugit facere rerum amet cupiditate tempora harum blanditiis labore, odio vel saepe! Quidem, eum autem? Blanditiis odio quo itaque in consequuntur. Nihil corrupti velit, expedita dicta laboriosam nisi iste illum explicabo voluptate sit rerum obcaecati aliquam est, quam, beatae magnam aspernatur dignissimos! Ducimus consequuntur reprehenderit voluptas fugiat temporibus, quas distinctio autem porro facere magnam provident, quia consequatur quis harum modi iste ipsa corporis nam soluta nulla labore officia inventore nisi. Porro cum molestiae, laborum ipsa sed nesciunt commodi maxime numquam, ullam sit aliquid natus magnam cupiditate soluta eum consequuntur dolore necessitatibus fugiat quod suscipit consequatur quisquam unde facere? Iste facilis perspiciatis illum minus doloribus ipsam inventore! Quis tempora aliquid repellendus voluptatum esse excepturi fugiat debitis quos quasi ducimus ipsa in odit ratione officiis ipsam illo, aperiam non perferendis quaerat numquam earum. Obcaecati, fugit. Quod optio sint dicta a, natus molestiae est. Non cumque, ipsam, eos voluptate necessitatibus repudiandae unde velit quos iusto eaque commodi, nulla pariatur officiis accusantium explicabo officia! Dolorum maiores, quibusdam praesentium impedit reprehenderit necessitatibus minima quaerat esse harum non eum quos aspernatur? Unde autem, consectetur sapiente dolores tempora aperiam deleniti eum nihil quidem, dicta optio cupiditate, ullam totam non! Minima at necessitatibus numquam a pariatur ea, dignissimos assumenda explicabo accusantium nulla, rerum eligendi vero porro modi deserunt. Repellat non hic aliquid ipsam, at adipisci vel, commodi cumque, enim nulla explicabo nobis? Necessitatibus veritatis libero dolorem pariatur, veniam molestiae dolorum. Sapiente, aliquid voluptates. Sit asperiores ipsum quos assumenda voluptatem quae quis magni ea! Quis nobis vero ratione possimus fugiat sit vel accusamus! Voluptate harum molestias non libero numquam accusamus aliquid blanditiis itaque magni, earum dolorem porro, eum quod maiores veniam totam beatae nobis perspiciatis iure possimus eligendi eius architecto deserunt illum. Natus, expedita tempore! Quasi a ab iusto quam nihil eveniet molestias ex odit fugit quas ipsum velit, qui, dolorum nesciunt aspernatur, asperiores consectetur! Voluptate molestiae esse doloribus quia autem dolores aliquid quo totam quibusdam, quos illo accusamus beatae dolor ipsa iusto ex distinctio temporibus voluptatum placeat, at, ea doloremque cum? Itaque nobis ratione saepe quisquam ad minima eaque est obcaecati, facilis illo eveniet dolorum, numquam in velit nihil quo nostrum deserunt? Iste quia ratione ullam amet non quo, incidunt harum rerum adipisci dolor? Suscipit a explicabo impedit, sed ipsum perferendis eum eveniet tenetur laudantium vitae distinctio est repellat quas nihil quidem exercitationem, quisquam nobis accusamus beatae. Vitae unde suscipit qui necessitatibus, eveniet possimus iure maiores, exercitationem a, aliquid repudiandae nostrum debitis. Adipisci, corrupti! Molestias quam iure officia, distinctio vel, quisquam reprehenderit repellat et nemo inventore modi repellendus, sed veritatis est doloribus. Nulla ea iure atque dicta, reiciendis id laudantium a nobis nihil saepe minima, facilis suscipit at? Dolore natus quis nemo odit neque deserunt adipisci autem voluptate ad facere, ipsa illum laboriosam est? Ab quos obcaecati quas eaque voluptate exercitationem aperiam asperiores earum maxime soluta quidem quia a odio, architecto tempore porro similique, consequatur molestiae? Optio natus exercitationem enim et quidem quos consequatur magnam eos? Possimus quaerat repellat excepturi aperiam veritatis tenetur nesciunt facere? Similique unde error est excepturi necessitatibus ipsam laudantium quos quam facilis suscipit. Dolor ipsam ullam molestiae vitae, ipsa beatae. Ducimus expedita laborum asperiores totam autem eligendi commodi iste voluptates ipsum repellendus accusamus inventore quam, quaerat est quia vel dolor alias voluptatibus qui nesciunt fugit eaque molestias aspernatur? Natus quo vel, excepturi distinctio nostrum beatae nulla facilis sunt. Eius voluptate tenetur, deserunt commodi dolore atque cum unde voluptatem blanditiis ipsam, suscipit ullam corrupti enim alias hic veritatis voluptatum fuga assumenda? Vero numquam ipsa voluptas voluptates deserunt harum sit hic! Reprehenderit sapiente esse aliquid illo, harum cum voluptates modi quaerat doloremque provident laboriosam dicta saepe deleniti, mollitia, ipsa animi quisquam. Facere, totam. Voluptatibus dolore vitae nostrum omnis quam temporibus? Dolores ad illo quas, ea, laboriosam sit vel vero magnam non eius distinctio tempore nam architecto. Modi ab ea molestiae hic est! Itaque neque cumque velit amet numquam aspernatur autem iste explicabo non nihil. Eum, sequi laudantium officiis enim ullam ea a quos magni aut, suscipit, labore impedit veritatis quisquam voluptatibus! Minus, quibusdam aspernatur? Amet voluptatibus aspernatur adipisci, qui unde illo consectetur sint tempore provident quibusdam illum ea cupiditate iusto molestias similique ad impedit rerum et natus. Voluptate quia facilis deserunt. Similique placeat commodi dolores, quis aut exercitationem totam voluptate eum aliquam iure? Tempore exercitationem expedita nisi distinctio quis? Accusamus eaque atque eius modi? Vero possimus sapiente aspernatur recusandae vel cum facere non nostrum harum mollitia adipisci odit, voluptate aliquid doloribus, ipsam est velit. Aliquid, quibusdam. Provident vel et quo esse officia, adipisci nulla a voluptas doloribus ipsam cum dolores quos placeat suscipit similique eius labore distinctio dolor illum! Error impedit non et, autem voluptatem culpa sint esse modi temporibus id nulla porro illum, nostrum quo adipisci ipsa suscipit dolorum ad consequuntur amet. Quis dicta commodi consequuntur, non aliquam officia assumenda dolorum magnam consectetur? Impedit fugiat suscipit perspiciatis eaque rerum, ratione debitis assumenda aliquid maiores nulla doloremque ea consequatur repellendus necessitatibus quod cupiditate accusamus voluptatibus praesentium vitae ex velit beatae minus? Et, obcaecati illum veniam incidunt quasi odit nulla perferendis delectus nisi beatae distinctio rerum recusandae neque alias, placeat quisquam porro eius ullam. Architecto sit explicabo modi amet excepturi obcaecati esse blanditiis temporibus, similique quo ut dignissimos? Libero omnis nesciunt id quasi distinctio aliquid laboriosam ipsa unde est. Minima quam unde dolore vero atque corrupti. Dolorem inventore perferendis ipsa ut fugit molestias magni. Quod aspernatur debitis maiores! Doloribus assumenda dignissimos, autem quaerat in animi ullam unde pariatur. Fugiat, totam nihil id adipisci, saepe minus asperiores similique praesentium maxime, dolor aperiam soluta doloremque quam et commodi ipsa quo a aliquam officia minima facere. In repellendus consectetur soluta, fuga reprehenderit molestias autem? Vitae iure similique veniam eaque adipisci laudantium sunt, necessitatibus cum earum suscipit. Tenetur, qui culpa porro a pariatur praesentium iure distinctio, ducimus saepe corporis tempore, ut ab totam animi facilis.
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/older/DIPLOMA/3YEARS/1ST YEAR/2ND SEM/PROGRAMMING/WEB DEVELOPMENT/LARAVEL/JOB/LARAVEL/VERSION3 (FINAL)TESTING/VERSION 1{NEET AND CLEAN} copy/JOBPORTALWITH COMPLIAINT testing AND CONTACT PAGE/resources/views/front/listquery.blade.php ENDPATH**/ ?>