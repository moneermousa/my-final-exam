<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/all.min.css')); ?>">
    <title>Tasks Managment - <?php echo $__env->yieldContent('title'); ?></title>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark p-3">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><span class="text-danger">Tasks </span>Managment</a>


        <button class="navbar-toggler"
                type="button" data-bs-toggle="collapse"
                data-bs-target="#collapsibleNavbar"
                aria-controls="collapsibleNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <?php if(auth()->guard()->guest()): ?>
                <ul class="navbar-nav">
                    <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>"><i class="fas fa-sign-in-alt"></i> Login</a>
                    </li>
                    
                    <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>"><i class="fas fa-user-plus"></i> Register</a>
                    </li>
                </ul>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('tasks.index')); ?>"><i class="fa-solid fa-book"></i>Tasks</a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('tasks.trash')); ?>"><i class="fas fa-trash-alt"></i>Trash Bin</a>
                    </li>
                    
                    <li class="nav-item">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="nav-link btn btn-link">
                                <i class="fas fa-power-off"></i> Logout (<?php echo e(Auth::user()->name); ?>)
                            </button>
                        </form>
                    </li>
                </ul>
            <?php endif; ?>
        </div>  
    </nav>


    <?php echo $__env->yieldContent('main_content'); ?>

    <script src="<?php echo e(asset('js/jquery-3.6.0.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/script.js')); ?>"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\_FINAL_EXAM\resources\views/layouts/main.blade.php ENDPATH**/ ?>