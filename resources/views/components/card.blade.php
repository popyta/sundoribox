@props(['product'])

<div x-data="productCard({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ asset('uploads/'.$product->image) }}')"
    class="border p-4 rounded shadow relative bg-white">

    @if($product->discount > 0)
    <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
        -{{ $product->discount }}%
    </div>
    @endif

    <img src="{{ asset('uploads/'.$product->image) }}" alt="{{ $product->name }}"
        class="w-full h-48 object-contain mb-4 rounded">

    <h2 class="font-bold mb-1">{{ $product->name }}</h2>
    <p class="text-pink-600 font-bold mb-2">৳{{ $product->price }}</p>

    <div class="flex gap-2 mb-4">
        <button @click="quantity = Math.max(1, quantity - 1)" class="px-2 bg-gray-200 rounded">-</button>
        <input type="number" x-model="quantity" class="w-16 text-center border rounded" min="1">
        <button @click="quantity++" class="px-2 bg-gray-200 rounded">+</button>
    </div>

    <button @click="addToCart()" class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700">
        Add to Cart
    </button>

    <div x-show="showCart" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
        <div @click.away="showCart=false" class="bg-white p-6 rounded w-96 relative">
            <button @click="showCart=false" class="absolute top-2 right-2 text-xl">&times;</button>
            <h2 class="font-bold text-xl mb-4">Added to Cart!</h2>
            <p x-text="name + ' - Quantity: ' + quantity"></p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('cart.index') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    View Cart (<span x-text="cartCount"></span>)
                </a>
                <button @click="showCart=false" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Continue
                    Shopping</button>
            </div>
        </div>
    </div>
</div>

<script>
function productCard(id, name, price, image) {
    return {
        id: id,
        name: name,
        price: price,
        image: image,
        quantity: 1,
        cartCount: {
            {
                session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0
            }
        },
        showCart: false,
        addToCart() {
            fetch('/cart/add/' + this.id, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        quantity: this.quantity
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.login) {
                        window.location.href = '/login';
                    }
                    if (data.success) {
                        this.cartCount = data.count;
                        this.showCart = true;
                    }
                });
        }
    }
}
</script>