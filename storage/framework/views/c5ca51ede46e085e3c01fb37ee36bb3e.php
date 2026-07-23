<div class="flex flex-col">
    <h1 class="text-2xl font-normal text-gray-900 mb-2"><?php echo e($product->name); ?></h1>
    <p class="text-lg font-medium text-gray-800 mb-6">Tk <?php echo e(number_format($product->price, 2)); ?></p>

    
    <div class="mb-6">
        <span class="block text-sm font-medium mb-2">Quantity</span>
        <div class="flex border border-gray-300 w-32">
            <button @click="quantity > 1 ? quantity-- : 1" class="px-4 py-2 hover:bg-gray-100">-</button>
            <span class="px-4 py-2 border-x w-full text-center" x-text="quantity"></span>
            <button @click="quantity < 5 ? quantity++ : 5" class="px-4 py-2 hover:bg-gray-100">+</button>
        </div>
    </div>

    
    <div class="flex justify-between items-center py-4 border-b border-gray-300">
        <span class="text-sm font-semibold uppercase tracking-wide">Product Code</span>
        <span
            class="text-sm font-medium text-gray-800 bg-gray-100 px-3 py-1 rounded">ARC-<?php echo e(1000 + $product->id); ?></span>
    </div>
</div><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/sections/product/info.blade.php ENDPATH**/ ?>