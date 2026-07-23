<div class="relative bg-gray-50 p-8 flex flex-col items-center justify-center border border-gray-100">
    <div class="w-full h-[400px] flex items-center justify-center overflow-hidden cursor-zoom-in"
        @mouseover="zoom = true" @mouseleave="zoom = false">
        <img :src="activeImage" alt="<?php echo e($product->name); ?>"
            class="max-h-[380px] w-auto object-contain transition-transform duration-500"
            :class="zoom ? 'scale-125' : 'scale-100'">
    </div>

    <button class="absolute left-4 text-gray-400 text-2xl hover:text-black">❮</button>
    <button class="absolute right-4 text-gray-400 text-2xl hover:text-black">❯</button>
    <div class="absolute bottom-4 flex gap-2">
        <div class="w-2 h-2 rounded-full bg-orange-600"></div>
        <div class="w-2 h-2 rounded-full bg-gray-300"></div>
        <div class="w-2 h-2 rounded-full bg-gray-300"></div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/sections/product/image-gallery.blade.php ENDPATH**/ ?>