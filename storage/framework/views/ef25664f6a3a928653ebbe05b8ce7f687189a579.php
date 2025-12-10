<?php $__env->startSection('content2'); ?>

    <!-- Ajax User Dashboard -->
    <?php echo $__env->make('theme3.user.ajax.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>
    
    


<?php echo $__env->make(template() . 'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/diginspire/laravelproject.diginspire.in/core/resources/views/theme3/user/dashboard.blade.php ENDPATH**/ ?>