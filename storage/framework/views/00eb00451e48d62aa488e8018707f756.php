
<div x-data="{ openSection: '<?php echo e(session('open_drawer') ? 'reviewsDrawer' : ''); ?>' }">

    
    <div @click="openSection = 'reviewsDrawer'"
        class="flex justify-between items-center py-5 border-b border-gray-200 cursor-pointer group hover:bg-gray-50 transition-all duration-300">
        <span class="text-[13px] font-bold tracking-widest text-gray-800 uppercase">
            Reviews (<?php echo e($product->reviews->count()); ?>)
        </span>
        <span class="text-gray-400 group-hover:translate-x-1 transition-transform duration-200">❯</span>
    </div>

    
    <div x-show="openSection === 'reviewsDrawer'" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-[100] w-full md:w-[1000px] bg-white shadow-2xl p-6 md:p-10 overflow-y-auto"
        x-cloak>

        
        <div class="flex justify-between items-center mb-8 border-b pb-6">
            <h2 class="text-2xl font-bold uppercase tracking-tighter">Customer Reviews</h2>
            <button @click="openSection = ''"
                class="text-3xl text-gray-400 hover:text-black transition">&times;</button>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white border rounded-lg p-6">
                    <h3 class="font-bold mb-4 text-sm uppercase">Write a Review</h3>
                    <form action="<?php echo e(route('review.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        
                        <input type="hidden" name="redirect_to_drawer" value="1">

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <select name="rating" class="w-full border border-gray-300 p-2 rounded text-sm">
                                <option value="5">★★★★★ (5 Stars)</option>
                                <option value="4">★★★★ (4 Stars)</option>
                            </select>
                            <input type="text" name="name" placeholder="Enter your name"
                                class="w-full border border-gray-300 p-2 rounded text-sm" required>
                        </div>
                        <textarea name="comment" class="w-full border border-gray-300 p-2 rounded text-sm mb-4" rows="3"
                            placeholder="Write your review here..." required></textarea>
                        <div class="flex justify-between items-center">
                            <input type="file" name="review_image" class="text-xs">
                            <button type="submit"
                                class="bg-pink-600 text-white px-6 py-2 rounded font-bold text-xs hover:bg-pink-700">Submit
                                Review</button>
                        </div>
                    </form>
                </div>

                
                <div class="space-y-6">
                    <h3 class="font-bold uppercase text-sm border-b pb-2">All Reviews (<?php echo e($product->reviews->count()); ?>)
                    </h3>

                    <?php $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border-b pb-6" x-data="{ showReplyForm: false }">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center font-bold text-xs">
                                    <?php echo e(substr($review->name, 0, 1)); ?>

                                </div>
                                <div>
                                    <p class="font-bold text-sm"><?php echo e($review->name); ?></p>
                                    <div class="text-yellow-400 text-[10px]">
                                        <?php for($i=1; $i<=$review->rating; $i++): ?> ★ <?php endfor; ?>
                                    </div>
                                </div>
                            </div>

                            
                            <form action="<?php echo e(route('review.destroy', $review->id)); ?>" method="POST"
                                onsubmit="return confirm('Are you sure?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                
                                <input type="hidden" name="redirect_to_drawer" value="1">
                                <button type="submit" class="text-red-500 text-[10px] hover:underline">Delete</button>
                            </form>
                        </div>

                        <p class="text-sm text-gray-700 mb-2"><?php echo e($review->comment); ?></p>

                        
                        <div class="flex items-center gap-4 mb-2">
                            <form action="<?php echo e(route('review.react', $review->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="type" value="like">
                                <input type="hidden" name="redirect_to_drawer" value="1">
                                <button type="submit"
                                    class="text-[14px] hover:scale-110 transition-transform">👍</button>
                            </form>
                            <form action="<?php echo e(route('review.react', $review->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="type" value="sad">
                                <input type="hidden" name="redirect_to_drawer" value="1">
                                <button type="submit"
                                    class="text-[14px] hover:scale-110 transition-transform">😢</button>
                            </form>
                        </div>

                        
                        <button @click="showReplyForm = !showReplyForm"
                            class="text-blue-600 text-[10px] font-bold underline uppercase">Reply</button>

                        <div x-show="showReplyForm" class="mt-2 bg-gray-50 p-3 rounded">
                            <form action="<?php echo e(route('review.reply', $review->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="redirect_to_drawer" value="1">
                                <textarea name="seller_response" class="w-full border p-2 text-xs"
                                    placeholder="Write a reply..." required></textarea>
                                <button type="submit"
                                    class="mt-2 bg-black text-white px-3 py-1 text-[10px] uppercase">Post Reply</button>
                            </form>
                        </div>

                        <?php if($review->seller_response): ?>
                        <div class="bg-pink-50 p-3 rounded text-xs border-l-4 border-pink-200 mt-2">
                            <p class="font-bold text-pink-600 uppercase mb-1">Seller Response</p>
                            <?php echo e($review->seller_response); ?>

                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="lg:col-span-1 space-y-6">
                <div class="border p-6 rounded-lg">
                    <h3 class="font-bold mb-4">Rating Summary</h3>
                    <div class="text-4xl font-bold">4.2</div>
                    <div class="text-yellow-400 my-2">★★★★★</div>
                    <p class="text-xs text-gray-500 mb-4">(<?php echo e($product->reviews->count()); ?> Reviews)</p>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="openSection === 'reviewsDrawer'" @click="openSection = ''"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[90]" x-cloak></div>
</div><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/sections/product/reviews.blade.php ENDPATH**/ ?>