

<?php $__env->startSection('content'); ?>

<h3>Add Student</h3>

<form method="post" action="?action=store">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <button type="submit">Save</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Sem3\Fullstack\Week8\Workshop\app\views/students/create.blade.php ENDPATH**/ ?>