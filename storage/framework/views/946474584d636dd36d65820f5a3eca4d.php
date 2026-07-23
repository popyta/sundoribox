

<?php $__env->startSection('content'); ?>


<?php if ($__env->exists('partials.hero')) echo $__env->make('partials.hero', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('partials.info-boxes')) echo $__env->make('partials.info-boxes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('partials.popular-categories')) echo $__env->make('partials.popular-categories', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



<?php if ($__env->exists('partials.popular-products')) echo $__env->make('partials.popular-products', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



<?php if ($__env->exists('partials.shop-get-more')) echo $__env->make('partials.shop-get-more', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('partials.app-download')) echo $__env->make('partials.app-download', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('partials.whats-new')) echo $__env->make('partials.whats-new', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('partials.view-more-top')) echo $__env->make('partials.view-more-top', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php if ($__env->exists('layouts.footer')) echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/home.blade.php ENDPATH**/ ?>