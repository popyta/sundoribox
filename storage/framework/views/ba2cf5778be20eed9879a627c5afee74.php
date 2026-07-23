

<?php $__env->startSection('content'); ?>

<?php
$cart = session('cart', []);
$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
$vat = $subtotal * 0.10; // আপনার ভ্যাট ক্যালকুলেশন অনুযায়ী
$total = $subtotal + $vat;
?>

<div class="max-w-md mx-auto p-6" x-data="{ openCoupon: false }">

    
    <div class="bg-black text-white py-3 text-center font-bold uppercase tracking-wide mb-6">
        CHECKOUT
    </div>

    
    <div class="border border-gray-200 p-4">
        <h2 class="font-bold text-lg mb-4 uppercase">ORDER SUMMARY</h2>
        <hr class="mb-4">

        
        <div class="border border-dashed border-gray-300 p-3 mb-6">
            <button @click="openCoupon = !openCoupon"
                class="flex justify-between w-full items-center font-medium text-gray-700">
                Apply Points/Credits/Gift Card
                <span x-text="openCoupon ? '▲' : '▼'"></span>
            </button>

            <div x-show="openCoupon" class="mt-4 space-y-4">
                <div>
                    <label class="text-xs font-bold uppercase text-gray-600">Gift Card / Voucher / Credit Note</label>
                    <div class="flex mt-1">
                        <input type="text" placeholder="Enter Number"
                            class="border border-gray-300 p-2 flex-grow text-sm">
                        <button class="bg-black text-white px-6 py-2 text-sm font-bold">APPLY</button>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold uppercase text-gray-600">Promotional Coupon</label>
                    <div class="flex mt-1">
                        <input type="text" placeholder="Enter Promo Code"
                            class="border border-gray-300 p-2 flex-grow text-sm">
                        <button class="bg-black text-white px-6 py-2 text-sm font-bold">APPLY</button>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="space-y-4 text-sm">
            <div class="flex justify-between font-medium">
                <span>Subtotal</span>
                <span>Tk <?php echo e(number_format($subtotal, 2)); ?></span>
            </div>
            <div class="flex justify-between items-start gap-4 text-gray-600">
                <span class="max-w-[70%]">Shipping (Free Shipping : within 3-4 days inside Dhaka, within 4-7 days
                    outside Dhaka)</span>
                <span class="font-medium text-black">Tk 0.00</span>
            </div>
            <div class="flex justify-between font-medium">
                <span>VAT</span>
                <span>Tk <?php echo e(number_format($vat, 2)); ?></span>
            </div>
            <hr>
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span>Tk <?php echo e(number_format($total, 2)); ?></span>
            </div>
        </div>

        
        <p class="text-xs text-gray-700 mt-6 leading-relaxed">
            Express delivery within 24 to 48 hours available for Dhaka City. Select option on next screen.
        </p>

        
        <form action="<?php echo e(route('checkout.place')); ?>" method="POST" class="mt-8">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="w-full bg-black text-white py-3 font-bold uppercase tracking-wider hover:bg-gray-800 transition">
                Proceed to Payment
            </button>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sundoribox\resources\views/checkout.blade.php ENDPATH**/ ?>