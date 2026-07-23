

<?php $__env->startSection('content'); ?>

<?php
$cart = session('cart', []);
?>

<div class="max-w-7xl mx-auto p-6">
    
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-xl font-bold uppercase">your (<?php echo e(count($cart)); ?> cart)</h1>

    </div>

    <?php if(count($cart) > 0): ?>
    
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-16">

        
        <div class="lg:col-span-3">
            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex gap-6 border-b pb-8 mb-8">
                <img src="<?php echo e(asset('uploads/'.$item['image'])); ?>" class="w-32 h-32 object-contain border"
                    alt="<?php echo e($item['name']); ?>">

                <div class="flex-grow">
                    <div class="flex justify-between font-bold mb-1">
                        <h2><?php echo e($item['name']); ?></h2>
                        <span>Tk <?php echo e(number_format($item['price'], 2)); ?></span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">In Stock</p>

                    <div class="text-sm mb-3">Quantity</div>
                    <div class="flex items-center border w-fit mb-4">
                        <button class="px-3 py-1 border-r"
                            onclick="updateCart(<?php echo e($id); ?>, <?php echo e($item['quantity'] - 1); ?>)">-</button>
                        <span class="px-4"><?php echo e($item['quantity']); ?></span>
                        <button class="px-3 py-1 border-l"
                            onclick="updateCart(<?php echo e($id); ?>, <?php echo e($item['quantity'] + 1); ?>)">+</button>
                    </div>

                    <div class="text-sm underline">
                        <a href="#">Gift Wrap</a> | <button onclick="removeCart(<?php echo e($id); ?>)"
                            class="hover:text-red-600">Remove</button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <a href="<?php echo e(route('home')); ?>"
                class="bg-black text-white px-8 py-3 font-bold uppercase text-sm inline-block">Continue Shopping</a>
        </div>

        
        <div class="lg:col-span-1">
            <div class="sticky top-6">
                <?php echo $__env->make('sections.product.checkout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>

    </div>
    <?php else: ?>
    <p class="text-center py-10 text-gray-500">Your cart is empty.</p>
    <?php endif; ?>
</div>


<script>
function updateCart(id, quantity) {
    quantity = Math.max(1, Math.min(5, quantity));
    fetch('<?php echo e(route("cart.update")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id: id,
            quantity: quantity
        })
    }).then(() => location.reload());
}

function removeCart(id) {
    fetch('<?php echo e(route("cart.remove")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id: id
        })
    }).then(() => location.reload());
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/cart/index.blade.php ENDPATH**/ ?>