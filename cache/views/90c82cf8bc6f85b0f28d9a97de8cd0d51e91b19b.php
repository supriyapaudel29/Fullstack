

<?php $__env->startSection('content'); ?>

<h3>Edit Student</h3>

<?php if($student): ?>
<form method="post" action="?action=update&id=<?php echo e($student['id']); ?>">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo e($student['name']); ?>" required><br><br>

    <button type="submit">Update</button>
</form>
<?php else: ?>
<p>Student not found.</p>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Sem3\Fullstack\Week8\Workshop\app\views/students/edit.blade.php ENDPATH**/ ?>