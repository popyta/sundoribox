<?php if(isset($newProducts) && $newProducts->count() > 0): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 relative group">
                <span class="inline-block">What's New</span>
                <span
                    class="absolute left-0 -bottom-1 w-full h-1 bg-gradient-to-r from-pink-500 via-purple-500 to-pink-500 scale-x-0 group-hover:scale-x-100 transition-transform origin-left rounded-full"></span>
            </h2>
            <a href="#" class="text-pink-500 font-semibold hover:underline">View More</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php $__currentLoopData = $newProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div
                class="bg-white rounded-2xl shadow-md hover:shadow-xl transform transition hover:-translate-y-1 duration-300 relative group">

                <div class="relative">
                    <img src="<?php echo e(asset('uploads/'.$product->image)); ?>"
                        class="h-44 w-full object-contain rounded-t-2xl p-4 bg-gray-50" alt="<?php echo e($product->name); ?>"
                        onerror="this.src='<?php echo e(asset('images/default.png')); ?>'">

                    <div
                        class="absolute top-3 right-3 bg-pink-500 text-white text-xs px-2 py-1 rounded-full font-semibold shadow">
                        NEW
                    </div>
                </div>

                <div class="p-4 space-y-2">
                    <h4 class="font-semibold text-gray-800 text-lg truncate"><?php echo e($product->name); ?></h4>
                    <span class="text-pink-500 font-bold text-md">৳<?php echo e($product->price); ?></span>

                    <button class="mt-2 w-full bg-gradient-to-r from-pink-500 to-purple-500 text-white py-2 rounded-lg font-medium text-sm 
                               hover:from-purple-500 hover:to-pink-500 transform hover:scale-105 transition">
                        🛒 Get <?php echo e(Str::words($product->name, 2)); ?>

                    </button>
                </div>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
</section>
<?php endif; ?> <?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/partials/whats-new.blade.php ENDPATH**/ ?>