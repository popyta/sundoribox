<div x-data="{ quantity: 1, cartCount: {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}, showCart: false }"
    class="border p-4 rounded shadow relative bg-white">

    <h2 class="font-bold mb-2">Setting Spray</h2>
    <p class="text-pink-600 font-bold mb-2">৳520</p>

    <div class="flex gap-2 mb-4">
        <button @click="quantity = Math.max(1, quantity - 1)" class="px-2 bg-gray-200 rounded">-</button>
        <input type="number" x-model="quantity" class="w-16 text-center border rounded" min="1">
        <button @click="quantity = quantity + 1" class="px-2 bg-gray-200 rounded">+</button>
    </div>

    <button @click="
        fetch('{{ route('cart.add', 1) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                cartCount = data.cart_count;
                showCart = true;
            }
        });
    " class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
        Add to Cart
    </button>

    {{-- Cart Modal --}}
    <div x-show="showCart" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
        <div @click.away="showCart = false" class="bg-white p-6 rounded w-96">
            <button @click="showCart = false" class="absolute top-2 right-2 text-xl">&times;</button>
            <h2 class="font-bold text-xl mb-4">Added to Cart!</h2>
            <p>Setting Spray - Quantity: <span x-text="quantity"></span></p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('cart.index') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    View Cart (<span x-text="cartCount"></span>)
                </a>
                <button @click="showCart = false" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">
                    Continue Shopping
                </button>
            </div>
        </div>
    </div>

</div>