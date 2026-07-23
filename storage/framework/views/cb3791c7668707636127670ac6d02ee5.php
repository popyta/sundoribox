
<div class="flex gap-2 mt-6">
    
    <button type="button" @click="showModal = true; addToCart(<?php echo e($product->id); ?>)"
        class="flex-grow bg-black text-white py-3 uppercase text-sm font-bold hover:bg-gray-800 transition">
        ADD TO BAG
    </button>
    <button type="button" class="border border-gray-300 px-4 py-3 text-lg hover:bg-gray-100">♡</button>
    <button type="button" class="border border-gray-300 px-4 py-3 text-lg hover:bg-gray-100">⚲</button>
</div>


<div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" x-cloak>
    <div class="bg-white p-6 max-w-lg w-full relative shadow-xl">
        <h2 class="text-lg font-bold mb-4 uppercase">Product Successfully Added To Your Bag.</h2>

        <div class="flex gap-4 mb-6">
            <img src="<?php echo e(asset('uploads/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>"
                class="w-20 h-20 object-cover border border-gray-200">
            <div>
                <p class="font-bold text-sm">Product Name: <?php echo e($product->name); ?></p>
                <p class="text-xs text-gray-600">Quantity: <span x-text="quantity"></span></p>
                <p class="text-sm font-bold mt-1">SubTotal: Tk <span
                        x-text="(quantity * <?php echo e($product->price); ?>).toFixed(2)"></span></p>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="button" @click="showModal = false"
                class="flex-grow bg-black text-white py-3 text-sm uppercase hover:bg-gray-800">Continue
                Shopping</button>
            <a href="<?php echo e(route('cart.index')); ?>"
                class="flex-grow bg-black text-white py-3 text-sm uppercase text-center hover:bg-gray-800">Go To Bag</a>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    let quantity = Alpine.evaluate(document.querySelector('[x-data]'), 'quantity');

    fetch("<?php echo e(route('cart.add', ':id')); ?>".replace(':id', productId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({
                quantity: quantity
            })
        })
        .then(res => res.json())
        .then(data => {
            console.log('Added to cart successfully');
        });
}
</script><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/sections/product/product-actions.blade.php ENDPATH**/ ?>