<section class="bg-gradient-to-r from-pink-50 to-white py-16 px-6 md:px-20 mt-16">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-10">
        <div class="flex-1">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Glow Your Beauty <span class="text-pink-500">with Sundoribox</span>
            </h1>
            <p class="mb-6 text-gray-600 text-lg">
                সেরা মেকআপ, স্কিনকেয়ার ও পার্সোনাল কেয়ার পণ্যসমূহ
            </p>
            <form action="<?php echo e(url('/search')); ?>" method="GET" class="flex">
                <input type="text" name="q" placeholder="কি খুঁজছেন?"
                    class="flex-1 border border-gray-300 px-4 py-2 rounded-l-md focus:outline-none">
                <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-r-md hover:bg-pink-600">
                    Search
                </button>
            </form>
        </div>
        <div class="flex-1">
            <img src="<?php echo e(asset('images/hero-woman.png')); ?>" alt="Hero Image" class="w-full rounded-lg shadow-lg">
        </div>
    </div>
</section><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/partials/hero.blade.php ENDPATH**/ ?>