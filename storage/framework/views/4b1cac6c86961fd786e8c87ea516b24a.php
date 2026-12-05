<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
                <div class="container px-5">
                    <a class="navbar-brand" href="/"><span class="fw-bolder text-primary"><?php echo e(app_name()); ?></span></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">
                            <li class="nav-item"><a class="nav-link" href="/"><?php echo e(__('Home')); ?></a></li>                                                           
                            <li class="nav-item"><a class="nav-link" href="/about"><?php echo e(__('About')); ?></a></li>
                            <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                            <li class="nav-item"><a class="nav-link"></a></li>

                            <?php if(auth()->guard()->guest()): ?>
                            <li class="nav-item">                            
                                <a class="btn btn-primary fw-bolder" href="<?php echo e(route('login')); ?>">
                                <div class="d-inline-block bi bi-box-arrow-in-right"></div>
                                    <?php echo e(__('Login')); ?>                                
                                </a>
                            </li>
                            
                            <li class="nav-item"><a class="nav-link"></a></li>

                            <?php if(user_registration()): ?>
                            <li class="nav-item">
                                <a class="btn btn-primary fw-bolder" href="<?php echo e(route('register')); ?>">
                                <div class="d-inline-block bi bi-person-circle"></div>
                                    <?php echo e(__('Register')); ?>

                                </a>
                            </li>
                            <?php endif; ?>
                            <?php else: ?>

                            <li class="nav-item"><a class="nav-link"></a></li>

                            <?php endif; ?>

                            <?php if(auth()->guard()->check()): ?>
                            
                    <div class=" "  aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_backend')): ?>  
                        
                        
                        
                            

                        <a class="btn btn-light fw-bolder" href="<?php echo e(route('backend.dashboard')); ?>">
                        <div class="d-inline-block bi bi-speedometer2"></div>
                                <?php echo e(__('Dashboard')); ?>                                
                        </a>
                        <?php endif; ?>      
                        
                        
                        <a class="btn btn-light fw-bolder" href="<?php echo e(route('frontend.users.profile', encode_id(auth()->user()->id))); ?>">
                            <div class="d-inline-block bi bi-person-circle"></div>
                            <?php echo e(Auth::user()->name); ?>

                        </a>
                                                                        
                        <a class="btn btn-light fw-bolder" href="<?php echo e(route('frontend.users.profileEdit', encode_id(auth()->user()->id))); ?>">
                        <div class="d-inline-block bi bi-gear"></div>
                                    <?php echo e(__('Settings')); ?>                                
                        </a>
                                                   
                                <a class="btn btn-primary fw-bolder" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="d-inline-block bi bi-box-arrow-in-left"></div>
                                    <?php echo e(__('Logout')); ?>                                
                                </a>
                            

                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                            <?php echo e(csrf_field()); ?>

                        </form>
                    <?php endif; ?>
                        </ul>
                    </div>
                </div>
</nav><?php /**PATH F:\Profissional\Eric Amorim\Sistemas\Blog2Go\resources\views/frontend/includes/nav.blade.php ENDPATH**/ ?>