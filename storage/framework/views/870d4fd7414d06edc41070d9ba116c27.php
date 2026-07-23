<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sundoribox</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
    [x-cloak] {
        display: none !important;
    }
    </style>
</head>

<body class="bg-gray-100 min-h-screen overflow-x-hidden">

    <div x-data="{ sidebarOpen: localStorage.getItem('sidebarStatus') === 'true', modalOpen: false, prod: {}, orderQty: 1 }"
        @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
        @open-quick-view.window="modalOpen = true; prod = $event.detail; orderQty = 1"
        x-init="$watch('sidebarOpen', value => localStorage.setItem('sidebarStatus', value))"
        class="relative min-h-screen flex flex-col">

        
        <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="flex flex-1 relative">
            
            <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <main :class="sidebarOpen ? 'md:ml-64' : 'ml-0'"
                class="flex-1 p-4 md:p-6 transition-all duration-300 ease-in-out">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>

        
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-black/30 z-30 md:hidden">
        </div>



    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/layouts/app.blade.php ENDPATH**/ ?>