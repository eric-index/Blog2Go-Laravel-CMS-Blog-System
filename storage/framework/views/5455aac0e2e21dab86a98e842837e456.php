<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link rel="apple-touch-icon" sizes="76x76" href="/backend/assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="/backend/assets/img/favicon.png">
    <title>
        <?php echo e(app_name()); ?> - Dashboard
    </title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="/backend/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="/backend/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="/backend/assets/css/nucleo-svg.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="/backend/assets/css/soft-ui-dashboard.css?v=1.0.3" rel="stylesheet" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <?php echo $__env->yieldPushContent('before-styles'); ?>

    <script src="<?php echo e(asset('vendor/jquery/jquery-3.6.4.min.js')); ?>"></script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app-backend.js']); ?>

    <link href="https://fonts.googleapis.com/css?family=Ubuntu&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Noto+Sans+Bengali+UI&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: Ubuntu, "Noto Sans Bengali UI", Arial, Helvetica, sans-serif
        }
    </style>

    <?php echo $__env->yieldPushContent('after-styles'); ?>

    <?php if (isset($component)) { $__componentOriginal71c6471fa76ce19017edc287b6f4508c = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.google-analytics','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('google-analytics'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal71c6471fa76ce19017edc287b6f4508c)): ?>
<?php $component = $__componentOriginal71c6471fa76ce19017edc287b6f4508c; ?>
<?php unset($__componentOriginal71c6471fa76ce19017edc287b6f4508c); ?>
<?php endif; ?>

    <?php echo \Livewire\Livewire::styles(); ?>

</head>

<body class="g-sidenav-show  bg-gray-100">

    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 "
        id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
                aria-hidden="true" id="iconSidenav"></i>
            <a class="align-items-center d-flex m-0 navbar-brand text-wrap" href="<?php echo e(route('backend.dashboard')); ?>">
                <img src="/backend/assets/img/logo-ct.png" class="navbar-brand-img h-100" alt="...">
                <span class="ms-3 font-weight-bold"><?php echo e(app_name()); ?></span>
            </a>
        </div>
        <hr class="horizontal dark mt-0">
        <div id="sidenav-collapse-main">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.dashboard'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.dashboard')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <svg width="12px" height="12px" viewBox="0 0 45 40" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <title>shop </title>
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g transform="translate(-1716.000000, -439.000000)" fill="#FFFFFF"
                                            fill-rule="nonzero">
                                            <g transform="translate(1716.000000, 291.000000)">
                                                <g transform="translate(0.000000, 148.000000)">
                                                    <path class="color-background opacity-6"
                                                        d="M46.7199583,10.7414583 L40.8449583,0.949791667 C40.4909749,0.360605034 39.8540131,0 39.1666667,0 L7.83333333,0 C7.1459869,0 6.50902508,0.360605034 6.15504167,0.949791667 L0.280041667,10.7414583 C0.0969176761,11.0460037 -1.23209662e-05,11.3946378 -1.23209662e-05,11.75 C-0.00758042603,16.0663731 3.48367543,19.5725301 7.80004167,19.5833333 L7.81570833,19.5833333 C9.75003686,19.5882688 11.6168794,18.8726691 13.0522917,17.5760417 C16.0171492,20.2556967 20.5292675,20.2556967 23.494125,17.5760417 C26.4604562,20.2616016 30.9794188,20.2616016 33.94575,17.5760417 C36.2421905,19.6477597 39.5441143,20.1708521 42.3684437,18.9103691 C45.1927731,17.649886 47.0084685,14.8428276 47.0000295,11.75 C47.0000295,11.3946378 46.9030823,11.0460037 46.7199583,10.7414583 Z">
                                                    </path>
                                                    <path class="color-background"
                                                        d="M39.198,22.4912623 C37.3776246,22.4928106 35.5817531,22.0149171 33.951625,21.0951667 L33.92225,21.1107282 C31.1430221,22.6838032 27.9255001,22.9318916 24.9844167,21.7998837 C24.4750389,21.605469 23.9777983,21.3722567 23.4960833,21.1018359 L23.4745417,21.1129513 C20.6961809,22.6871153 17.4786145,22.9344611 14.5386667,21.7998837 C14.029926,21.6054643 13.533337,21.3722507 13.0522917,21.1018359 C11.4250962,22.0190609 9.63246555,22.4947009 7.81570833,22.4912623 C7.16510551,22.4842162 6.51607673,22.4173045 5.875,22.2911849 L5.875,44.7220845 C5.875,45.9498589 6.7517757,46.9451667 7.83333333,46.9451667 L19.5833333,46.9451667 L19.5833333,33.6066734 L27.4166667,33.6066734 L27.4166667,46.9451667 L39.1666667,46.9451667 C40.2482243,46.9451667 41.125,45.9498589 41.125,44.7220845 L41.125,22.2822926 C40.4887822,22.4116582 39.8442868,22.4815492 39.198,22.4912623 Z">
                                                    </path>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                            <span class="nav-link-text ms-1">Dashboard</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="<?php echo e(route('backend.dashboard')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <svg width="12px" height="12px" viewBox="0 0 45 40" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <title>shop </title>
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g transform="translate(-1716.000000, -439.000000)" fill="#FFFFFF"
                                            fill-rule="nonzero">
                                            <g transform="translate(1716.000000, 291.000000)">
                                                <g transform="translate(0.000000, 148.000000)">
                                                    <path class="color-background opacity-6"
                                                        d="M46.7199583,10.7414583 L40.8449583,0.949791667 C40.4909749,0.360605034 39.8540131,0 39.1666667,0 L7.83333333,0 C7.1459869,0 6.50902508,0.360605034 6.15504167,0.949791667 L0.280041667,10.7414583 C0.0969176761,11.0460037 -1.23209662e-05,11.3946378 -1.23209662e-05,11.75 C-0.00758042603,16.0663731 3.48367543,19.5725301 7.80004167,19.5833333 L7.81570833,19.5833333 C9.75003686,19.5882688 11.6168794,18.8726691 13.0522917,17.5760417 C16.0171492,20.2556967 20.5292675,20.2556967 23.494125,17.5760417 C26.4604562,20.2616016 30.9794188,20.2616016 33.94575,17.5760417 C36.2421905,19.6477597 39.5441143,20.1708521 42.3684437,18.9103691 C45.1927731,17.649886 47.0084685,14.8428276 47.0000295,11.75 C47.0000295,11.3946378 46.9030823,11.0460037 46.7199583,10.7414583 Z">
                                                    </path>
                                                    <path class="color-background"
                                                        d="M39.198,22.4912623 C37.3776246,22.4928106 35.5817531,22.0149171 33.951625,21.0951667 L33.92225,21.1107282 C31.1430221,22.6838032 27.9255001,22.9318916 24.9844167,21.7998837 C24.4750389,21.605469 23.9777983,21.3722567 23.4960833,21.1018359 L23.4745417,21.1129513 C20.6961809,22.6871153 17.4786145,22.9344611 14.5386667,21.7998837 C14.029926,21.6054643 13.533337,21.3722507 13.0522917,21.1018359 C11.4250962,22.0190609 9.63246555,22.4947009 7.81570833,22.4912623 C7.16510551,22.4842162 6.51607673,22.4173045 5.875,22.2911849 L5.875,44.7220845 C5.875,45.9498589 6.7517757,46.9451667 7.83333333,46.9451667 L19.5833333,46.9451667 L19.5833333,33.6066734 L27.4166667,33.6066734 L27.4166667,46.9451667 L39.1666667,46.9451667 C40.2482243,46.9451667 41.125,45.9498589 41.125,44.7220845 L41.125,22.2822926 C40.4887822,22.4116582 39.8442868,22.4815492 39.198,22.4912623 Z">
                                                    </path>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                            <span class="nav-link-text ms-1">Dashboard</span>
                        </a>
                    <?php endif; ?>
                </li>

                <li class="nav-item mt-2">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Blog</h6>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.posts.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.posts.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-file-post"></i>
                            </div>
                            <span class="nav-link-text ms-1">Posts</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="<?php echo e(route('backend.posts.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow  border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-file-post "></i>
                            </div>
                            <span class="nav-link-text ms-1">Posts</span>
                        </a>
                    <?php endif; ?>
                </li>

                <li class="nav-item pb-2">
                    <?php if(Route::current()->getName() == 'backend.categories.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.categories.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-list-task "></i>
                            </div>
                            <span class="nav-link-text ms-1">Categories</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="<?php echo e(route('backend.categories.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-list-task "></i>
                            </div>
                            <span class="nav-link-text ms-1">Categories</span>
                        </a>
                    <?php endif; ?>
                </li>

                <li class="nav-item pb-2">
                    <?php if(Route::current()->getName() == 'backend.tags.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.tags.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-tags-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Tags</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="<?php echo e(route('backend.tags.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-tags-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Tags</span>
                        </a>
                    <?php endif; ?>
                </li>

                <li class="nav-item pb-2">
                    <?php if(Route::current()->getName() == 'backend.comments.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.comments.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-chat-left-text-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Comments</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.comments.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-chat-left-text-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Comments</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item pb-2">

                    <?php if(Route::current()->getName() == 'backend.notifications.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.notifications.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-bell-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Notifications</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.notifications.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-bell-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Notifications</span>
                        </a>
                    <?php endif; ?>
                </li>
                </li>
                <li class="nav-item mt-2">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Management</h6>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.settings'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.settings')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-gear-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Settings</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.settings')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-gear-fill "></i>
                            </div>
                            <span class="nav-link-text ms-1">Settings</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.backups.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.backups.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-return-left "></i>
                            </div>
                            <span class="nav-link-text ms-1">Backups</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.backups.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-arrow-return-left "></i>
                            </div>
                            <span class="nav-link-text ms-1">Backups</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Access Control</h6>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.users.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.users.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Users</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.users.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-people-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Users</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'backend.roles.index'): ?>
                        <a class="nav-link active" href="<?php echo e(route('backend.roles.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <span class="nav-link-text ms-1">Roles</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('backend.roles.index')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-shield-check"></i>
                            </div>
                            <span class="nav-link-text ms-1">Roles</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Log Viewer</h6>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'log-viewer::dashboard'): ?>
                        <a class="nav-link active" href="<?php echo e(route('log-viewer::dashboard')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-display-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Dashboard</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('log-viewer::dashboard')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-display-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Dashboard</span>
                        </a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <?php if(Route::current()->getName() == 'log-viewer::logs.list'): ?>
                        <a class="nav-link active" href="<?php echo e(route('log-viewer::logs.list')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-event-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Logs by Date</span>
                        </a>
                    <?php else: ?>
                        <a class="nav-link " href="<?php echo e(route('log-viewer::logs.list')); ?>">
                            <div
                                class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                                <i style="color: #344767;" class="bi bi-calendar-event-fill"></i>
                            </div>
                            <span class="nav-link-text ms-1">Logs by Date</span>
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </aside>

    <?php
    $notifications = optional(auth()->user())->unreadNotifications;
    $notifications_count = optional($notifications)->count();
    $notifications_latest = optional($notifications)->take(5);
    ?>


    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
            <div class="container-fluid py-1 px-3">

                <div class="d-flex justify-content-end" id="navbar">

                    <ul class="navbar-nav  justify-content-end">
                        <li class="nav-item d-flex align-items-center">
                            <a href="<?php echo e(route('frontend.index')); ?>" target="_blank"
                                class="btn btn-primary btn-sm mb-0" role="button" aria-pressed="true">
                                View Blog
                            </a>
                        </li>
                        <li class="nav-item d-flex align-items-center">
                            <a href="" class="nav-link text-body font-weight-bold px-0">
                                <i class=""></i>
                                <span class="d-sm-inline d-none"></span>
                            </a>
                        </li>
                        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item px-3 d-flex align-items-center">
                            <a href="<?php echo e(route('backend.settings')); ?>" class="nav-link text-body p-0">
                                <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown pe-2 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <?php if($notifications_count >= '1'): ?>
                                    <i class="fa fa-bell cursor-pointer danger"> <span
                                            class="badge bg-danger ml-auto"><?php echo e($notifications_count); ?></span></i>
                                <?php else: ?>
                                    <i class="fa fa-bell cursor-pointer info"> <span
                                            class="badge bg-info ml-auto"><?php echo e($notifications_count); ?></span></i>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4"
                                aria-labelledby="dropdownMenuButton">
                                <?php echo e(__('You have')); ?> <?php if($notifications_count >= '1'): ?>
                                    <span class="badge bg-danger ml-auto"><?php echo e($notifications_count); ?></span></i>
                                <?php else: ?>
                                    <span class="badge bg-info ml-auto"><?php echo e($notifications_count); ?></span></i>
                                <?php endif; ?>
                                <?php echo e(__('notifications')); ?>.
                                <br>
                                <a href="<?php echo e(route('backend.notifications.index')); ?>" class="text-bold">
                                    <?php echo e(__('See notifications')); ?>

                                </a>
                            </ul>
                        </li>
                        <li class="nav-item dropdown pe-2 d-flex align-items-center">
                            <a href="javascript:;" class="text-bold" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-translate"></i>&nbsp; <?php echo e(strtoupper(App::getLocale())); ?>

                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4"
                                aria-labelledby="dropdownMenuButton">
                                <div class="text-bold"><?php echo e(__('Change Language')); ?></div>
                                <?php $__currentLoopData = config('app.available_locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $title): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a class="dropdown-item" href="<?php echo e(route('language.switch', $locale)); ?>">
                                        <?php echo e($title); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </li>
                        <li class="nav-item dropdown pe-2 d-flex align-items-center">
                            <a href="javascript:;" class="text-bold" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img class="text-center rounded-3" style="width: 40px;"
                                    src="<?php echo e(asset(auth()->user()->avatar)); ?>" alt="Account" />
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4"
                                aria-labelledby="dropdownMenuButton">
                                <div class="text-bold"><?php echo e(__('Account')); ?></div>
                                <a class="dropdown-item"
                                    href="<?php echo e(route('backend.users.profile', Auth::user()->id)); ?>">
                                    <i class="bi bi-person-circle"></i> <?php echo e(Auth::user()->name); ?>

                                </a>
                                <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-in-left"></i> <?php echo e(__('Logout')); ?>

                                </a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST"
                                    style="display: none;">
                                    <?php echo e(csrf_field()); ?>

                                </form>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <?php echo $__env->yieldContent('content'); ?>
            <footer class="footer pt-3  ">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-lg-between">
                        <div class="col-lg-6 mb-lg-0 mb-4">
                            <div class="copyright text-center text-sm text-muted text-lg-start">
                                &copy; <?php echo e(app_name()); ?> -
                                <script>
                                    document.write(new Date().getFullYear())
                                </script>. <?php echo setting('footer_text'); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
    </main>




    <!--   Core JS Files   -->
    <script src="/backend/assets/js/core/popper.min.js"></script>
    <script src="/backend/assets/js/core/bootstrap.min.js"></script>
    <script src="/backend/assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="/backend/assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="/backend/assets/js/plugins/fullcalendar.min.js"></script>
    <script src="/backend/assets/js/plugins/chartjs.min.js"></script>

    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>

    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="/backend/assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>

    <!-- Scripts -->
    <?php echo $__env->yieldPushContent('before-scripts'); ?>

    <?php echo \Livewire\Livewire::scripts(); ?>


    <?php echo $__env->yieldPushContent('after-scripts'); ?>
    <!-- / Scripts -->
</body>

</html>
<?php /**PATH F:\Profissional\Eric Amorim\Sistemas\Blog2Go\resources\views/backend/layouts/app.blade.php ENDPATH**/ ?>