

<?php $__env->startSection('title', 'Edit Task'); ?>


<?php $__env->startSection('main_content'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">
            <i class="fas fa-trash-alt text-danger me-2"></i> Trash Bin
        </h3>
        <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Tasks
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small fw-bold">
                    <tr>
                        <th class="ps-4 py-3">TASK TITLE</th>
                        <th>DELETED AT</th>
                        <th class="text-end pe-4">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $trashedTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="text-decoration-line-through text-muted"><?php echo e($task->title); ?></div>
                        </td>
                        <td><?php echo e($task->deleted_at->diffForHumans()); ?></td>
                        <td class="text-end pe-4">
                            <a href="<?php echo e(route('tasks.restore', $task->id)); ?>" class="btn btn-sm btn-success shadow-sm">
                                <i class="fas fa-undo"></i> Restore
                            </a>
                            
                            <form action="<?php echo e(route('tasks.forceDelete', $task->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('حذف نهائي؟ لا يمكن التراجع!')">
                                    <i class="fas fa-times-circle"></i> Permanent Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">Empty</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_FINAL_EXAM\resources\views/tasks/trash.blade.php ENDPATH**/ ?>