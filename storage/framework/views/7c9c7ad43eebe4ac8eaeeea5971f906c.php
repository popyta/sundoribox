<?php if(isset($popularProducts) && $popularProducts->isNotEmpty()): ?>
<section class="py-14 bg-gradient-to-b from-pink-50 to-white">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">
                    🌸 Popular on <span class="text-pink-500">Sundoribox</span>
                </h2>
                <p class="text-gray-600 mt-2 max-w-xl">
                    Discover our most loved and best-selling products...
                </p>
            </div>

            <a href="#"
                class="mt-4 md:mt-0 inline-block bg-pink-500 text-white px-6 py-2 rounded-full font-semibold hover:bg-pink-600 transition">
                View All
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php $__currentLoopData = $popularProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div
                class="group bg-white p-4 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-1 relative">

                
                <a href="<?php echo e(route('product.show', $product->id)); ?>"
                    class="block bg-pink-50 rounded-lg p-2 mb-3 overflow-hidden relative">
                    <img src="<?php echo e(asset('uploads/'.$product->image)); ?>" loading="lazy"
                        class="h-40 w-full object-contain transition duration-300 group-hover:scale-105"
                        alt="<?php echo e($product->name); ?>" onerror="this.src='<?php echo e(asset('images/default.png')); ?>'">

                    
                    <div
                        class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 flex items-center justify-center transition">
                        <span
                            class="opacity-0 group-hover:opacity-100 bg-white text-pink-500 text-[10px] font-bold px-3 py-1 rounded-full shadow-sm">
                            Quick View
                        </span>
                    </div>
                </a>

                
                <div class="mb-3 h-16 overflow-hidden">
                    <h4 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2">
                        <?php echo e($product->name); ?>

                    </h4>
                    <span class="text-pink-500 font-bold text-lg">
                        ৳<?php echo e(number_format($product->price, 2)); ?>

                    </span>
                </div>

                
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="w-full bg-pink-500 hover:bg-pink-600 text-white text-xs font-bold py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </form>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
</section>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/partials/popular-products.blade.php ENDPATH**/ ?>