

<?php $__env->startSection('title', 'Tasks'); ?>


<?php $__env->startSection('main_content'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-list-check text-primary"></i> My Tasks</h2>
        <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus"></i> Add New Task
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Task Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark"><?php echo e($task->title); ?></div>
                            <small class="text-muted"><?php echo e(Str::limit($task->description, 50)); ?></small>
                        </td>
                        <td>
                            
                            <span class="badge rounded-pill" style="background-color: <?php echo e($task->category->color); ?>; color: #fff;">
                                <?php echo e($task->category->name); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($task->status == 'completed'): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                <a href="<?php echo e(route('tasks.edit', $task->id)); ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                 
                                <form action="<?php echo e(route('tasks.destroy', $task->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Archive this task?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <?php echo e($tasks->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_FINAL_EXAM\resources\views/tasks/index.blade.php ENDPATH**/ ?>