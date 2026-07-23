
<div x-data="{ openSection: '' }">

    
    <div @click="openSection = 'drawer'"
        class="flex justify-between items-center py-5 border-b border-gray-200 cursor-pointer group hover:bg-gray-50 transition-all duration-300">
        <span class="text-sm font-bold uppercase tracking-widest text-gray-800 group-hover:text-black">
            পণ্যের বিবরণ
        </span>
        <span class="text-gray-400 group-hover:translate-x-1 transition-transform duration-200">❯</span>
    </div>

    
    <div x-show="openSection === 'drawer'" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-[100] w-full md:w-[450px] bg-white shadow-2xl p-8 overflow-y-auto" x-cloak>

        
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-extrabold uppercase tracking-tighter">বিস্তারিত</h2>
            <button @click="openSection = ''"
                class="text-3xl text-gray-400 hover:text-black transition">&times;</button>
        </div>

        
        <div class="text-sm text-gray-700 leading-relaxed space-y-8">

            
            <?php if(empty($product->description) && empty($product->ingredients) && empty($product->usage) &&
            empty($product->net_weight) && empty($product->care)): ?>
            <div class="p-4 bg-red-50 text-red-700 rounded-md border border-red-200 text-center">
                <p class="font-bold">তথ্য পাওয়া যায়নি!</p>
                <p class="text-xs mt-2">ডাটাবেসে এই প্রোডাক্টের জন্য কোনো বিবরণ বা তথ্য ইনপুট দেওয়া নেই।
                    অনুগ্রহ করে ডাটাবেস চেক করুন।</p>
            </div>
            <?php endif; ?>

            
            <?php if(!empty($product->description)): ?>
            <div>
                <h4 class="font-black uppercase text-[12px] tracking-[0.2em] text-gray-900 mb-3 border-b pb-2">
                    পণ্যের বিবরণ</h4>
                <p class="text-gray-600 leading-7 text-justify">
                    <?php echo e($product->description); ?></p>
            </div>
            <?php endif; ?>

            
            <?php if(!empty($product->ingredients) || !empty($product->usage)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php if(!empty($product->ingredients)): ?>
                <div class="bg-gray-50 p-4 rounded-md">
                    <h4 class="font-black uppercase text-[11px] tracking-widest text-gray-900 mb-2 flex items-center">
                        <span class="w-1.5 h-1.5 bg-black rounded-full mr-2"></span> উপাদান
                    </h4>
                    <p class="text-gray-600 text-xs">
                        <?php echo e($product->ingredients); ?></p>
                </div>
                <?php endif; ?>
                <?php if(!empty($product->usage)): ?>
                <div class="bg-gray-50 p-4 rounded-md">
                    <h4 class="font-black uppercase text-[11px] tracking-widest text-gray-900 mb-2 flex items-center">
                        <span class="w-1.5 h-1.5 bg-black rounded-full mr-2"></span> ব্যবহারের নিয়ম
                    </h4>
                    <p class="text-gray-600 text-xs"><?php echo e($product->usage); ?>

                    </p>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            
            <?php if(!empty($product->net_weight) || !empty($product->care)): ?>
            <div class="pt-2">
                <h4 class="font-black uppercase text-[12px] tracking-[0.2em] text-gray-900 mb-5">পণ্যের
                    বৈশিষ্ট্য</h4>
                <div class="space-y-3">
                    <?php if(!empty($product->net_weight)): ?>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100 px-2">
                        <span class="text-gray-500 font-medium">নিট
                            ওজন</span>
                        <span class="font-bold text-gray-900"><?php echo e($product->net_weight); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($product->care)): ?>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100 px-2">
                        <span class="text-gray-500 font-medium">যত্ন</span>
                        <span class="text-sm font-semibold text-gray-700 text-right"><?php echo e($product->care); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    
    <div x-show="openSection === 'drawer'" @click="openSection = ''"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[90]" x-cloak>
    </div>
</div><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/sections/product/description-drawer.blade.php ENDPATH**/ ?>