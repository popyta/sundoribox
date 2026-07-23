

<?php $__env->startSection('content'); ?>

<div class="max-w-screen-2xl mx-auto px-3 md:px-5 py-8">

    
    <div
        class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10 bg-white rounded-3xl p-6 shadow-sm border border-gray-100">

        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                <?php echo e($category->name); ?>

            </h1>

            <div class="mt-3 h-1.5 w-20 rounded-full bg-gradient-to-r from-pink-500 to-purple-500"></div>
        </div>

        <div class="bg-gray-50 border border-gray-100 px-5 py-3 rounded-2xl">
            <span class="text-sm font-semibold text-gray-600">
                <?php echo e($products->count()); ?> Products available
            </span>
        </div>

    </div>

    
    <?php if($category->children && $category->children->count() > 0): ?>

    <div class="mb-12">

        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
            <span class="w-2 h-7 bg-pink-500 rounded-full"></span>
            সাব-ক্যাটাগরিগুলো
        </h2>

        
        <div class="flex flex-wrap gap-4">

            <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <a href="<?php echo e(route('category.show', $child->slug)); ?>" class="px-6 py-3 rounded-full bg-white border border-gray-100 shadow-sm
                        hover:shadow-lg hover:bg-pink-500 hover:text-white
                        transition-all duration-300 font-semibold text-gray-700">

                <?php echo e($child->name); ?>


            </a>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

    
    <div class="flex items-center gap-4 my-12">

        <hr class="flex-1 border-gray-100">

        <span class="text-gray-400 font-medium">
            সব পণ্য
        </span>


        <hr class="flex-1 border-gray-100">

    </div>

    <?php endif; ?>

    
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 md:gap-6">

        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <?php echo $__env->make('components.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        
        <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
            <p class="text-gray-500 font-medium">এই ক্যাটাগরিতে কোনো পণ্য খুঁজে পাওয়া যায়নি।</p>
        </div>

        <?php endif; ?> 

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/categories/show.blade.php ENDPATH**/ ?>