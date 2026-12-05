<?php $__env->startSection('title'); ?> <?php echo e(__("Posts")); ?> <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


            <!-- Projects Section-->
            <section class="py-5">
                <div class="container px-5 mb-5">
                    <div class="text-center mb-5">
                        <h1 class="display-5 fw-bolder mb-0">
                            <span class="text-gradient d-inline"><?php echo e(__("Articles")); ?></span>
                        </h1>
						<p>
						    We publish articles on a number of topics.			
                            <br>
							We encourage you to read our posts and let us know your feedback. It would be really help us to move forward.
						</p>
                    </div>
                    <div class="row gx-5 justify-content-center">
					<?php $__currentLoopData = $$module_name; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $$module_name_singular): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    $details_url = route("frontend.$module_name.show",[encode_id($$module_name_singular->id), $$module_name_singular->slug]);
                    ?>
                        <div class="col-lg-11 col-xl-9 col-xxl-8">
						
                            <!-- Project Card 1-->
                            <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                                <div class="card-body p-0">
                                <img class="img-fluid" src="<?php echo e($$module_name_singular->featured_image); ?>" alt="..." />
                                    <div class="d-flex align-items-center">
                                        <div class="p-5">                                            
                                            <h2 href="<?php echo e($details_url); ?>" class="fw-bolder"><?php echo e($$module_name_singular->name); ?></h2>											                                 
                                            											
                                            <p><?php echo e($$module_name_singular->intro); ?></p>

                                            <div class="d-flex align-items-center">
                                            
                                            <p class="bi bi-pencil-fill">
                                                <?php echo e(__('Written by')); ?>:
                                                
                                                <?php echo isset($$module_name_singular->created_by_alias)? $$module_name_singular->created_by_alias : '
                                                '.$$module_name_singular->created_by_name.'
                                                '; ?>

                                            </p> 
                                            <img class="rounded-circle" style="width: 25px;" src="<?php echo e($$module_name_singular->avatar); ?>">
                                            
                                            <p>ㅤ</p>
											
											<p class="bi bi-list-ul">
                                                <?php echo e(__('Category')); ?>:
											    <a class="btn btn-outline fw-bolder" href="<?php echo e(route('frontend.categories.show', [encode_id($$module_name_singular->category_id), $$module_name_singular->category->slug])); ?>"><?php echo e($$module_name_singular->category_name); ?></a>
											</p>

                                            </div>
											
											<p class="bi bi-tag-fill">
                                                <?php echo e(__('Tags')); ?>:
                                                <?php $__currentLoopData = $$module_name_singular->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a class="btn btn-outline fw-bolder" href="<?php echo e(route('frontend.tags.show', [encode_id($tag->id), $tag->slug])); ?>">
                                                <?php echo e($tag->name); ?>

                                                </a>
                                                <!-- text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 -->
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </p>

                                            <div class="text-end">
                                                <a class="btn btn-primary fw-bolder" href="<?php echo e($details_url); ?>">
                                                <?php echo e(__('Read More')); ?>     
                                                <div class="d-inline-block bi bi-arrow-right-short"></div>                         
                                                </a>                            
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                            </div>                            
                        </div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
					<div class="d-flex justify-content-center w-100 mt-3">
        <?php echo e($$module_name->links()); ?>

    </div>
                </div>
            </section>
            <!-- Call to action section-->
            <section class="py-5 bg-gradient-primary-to-secondary text-white">
                <div class="container px-5 my-5">
                    <div class="text-center">
                        <h2 class="display-4 fw-bolder mb-4">Let's post something together</h2>
                        <a class="btn btn-outline-light btn-lg px-5 py-3 fs-6 fw-bolder" href="contact.html"><?php echo e(__('Contact me')); ?></a>
                    </div>
                </div>
            </section>
        

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\Profissional\Eric Amorim\Sistemas\Blog2Go\Modules/Article\Resources/views/frontend/posts/index.blade.php ENDPATH**/ ?>