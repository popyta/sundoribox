

<?php $__env->startSection('content'); ?>


<div class="max-w-[1200px] mx-auto px-4 py-8" x-data="{ 
    activeImage: '<?php echo e(asset('uploads/' . $product->image)); ?>',
    quantity: 1, 
    openSection: '',
    showModal: false,
    zoom: false
}">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        
        <?php echo $__env->make('sections.product.image-gallery', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="flex flex-col">
            
            <?php echo $__env->make('sections.product.info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            
            <?php echo $__env->make('sections.product.description-drawer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            
            <?php echo $__env->make('sections.product.reviews', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            
            <?php echo $__env->make('sections.product.product-actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/product_details.blade.php ENDPATH**/ ?>