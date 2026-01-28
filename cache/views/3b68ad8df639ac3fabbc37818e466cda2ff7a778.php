

<?php $__env->startSection('content'); ?>

<a href="?action=create">Add New Student</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($student['id']); ?></td>
            <td><?php echo e($student['name']); ?></td>
            <td>
                <a href="?action=edit&id=<?php echo e($student['id']); ?>">Edit</a> |
                <a href="?action=delete&id=<?php echo e($student['id']); ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Sem3\Fullstack\Week8\Workshop\app\views/students/index.blade.php ENDPATH**/ ?>