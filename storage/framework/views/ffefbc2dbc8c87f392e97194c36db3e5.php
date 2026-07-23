<aside x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full" @click.away="sidebarOpen = false"
    class="fixed left-0 top-16 w-64 bg-white border-r h-screen z-40 overflow-y-auto shadow-lg" style="display: none;">

    <div x-data="{
        openId: null,
        init() {
            let currentPath = window.location.pathname;
            let categories = <?php echo e(json_encode($categories ?? [])); ?>;
            categories.forEach(cat => {
                if (currentPath.includes(cat.slug)) { this.openId = cat.id; }
                if (cat.children) {
                    cat.children.forEach(sub => {
                        if (currentPath.includes(sub.slug)) { this.openId = cat.id; }
                    });
                }
            });
        }
    }" class="py-4">

        
        <?php $__currentLoopData = ($categories ?? [])->where('parent_id', null); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="border-b last:border-0 border-gray-100">

            
            <div @click="
                    <?php if($cat->children && $cat->children->count() > 0): ?>
                        openId = (openId == <?php echo e($cat->id); ?>) ? null : <?php echo e($cat->id); ?>

                    <?php else: ?>
                        window.location.href = '<?php echo e(route('category.show', $cat->slug)); ?>'
                    <?php endif; ?>
                 "
                class="flex items-center justify-between px-5 py-3 cursor-pointer transition-all duration-200 select-none"
                :class="openId == <?php echo e($cat->id); ?> || window.location.pathname.includes('<?php echo e($cat->slug); ?>') ? 'bg-purple-50 text-purple-700 font-bold' : 'text-gray-800 hover:bg-gray-50'">

                <span class="text-[14px] font-medium tracking-wide"><?php echo e($cat->name); ?></span>

                <?php if($cat->children && $cat->children->count() > 0): ?>
                <i class="fa fa-chevron-down text-[10px] transition-transform duration-300 text-gray-400"
                    :class="openId == <?php echo e($cat->id); ?> ? 'rotate-180 text-purple-600' : ''"></i>
                <?php endif; ?>
            </div>

            
            <?php if($cat->children && $cat->children->count() > 0): ?>
            <div x-show="openId == <?php echo e($cat->id); ?>" x-collapse x-cloak
                class="bg-gray-50 border-l-4 border-purple-400/40 py-1">

                <?php $__currentLoopData = $cat->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('category.show', $sub->slug)); ?>"
                    class="block py-2 pl-10 pr-4 text-[13px] text-gray-600 hover:text-purple-700 hover:bg-purple-100/40 transition-colors font-normal"
                    :class="window.location.pathname.includes('<?php echo e($sub->slug); ?>') ? 'text-purple-700 font-semibold bg-purple-50' : ''">
                    <?php echo e($sub->name); ?>

                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
            <?php endif; ?>

        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</aside><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>