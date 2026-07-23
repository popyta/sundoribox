<div x-data="{ open: false }"
    class="group border rounded-lg p-4 shadow hover:shadow-lg transition duration-300 relative bg-white">

    {{-- Discount Badge --}}
    @if(isset($product->discount) && $product->discount > 0)
    <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded z-10">
        -{{ $product->discount }}%
    </div>
    @endif

    {{-- Product Image --}}
    <img src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}"
        class="w-full h-48 object-contain mb-4 rounded">

    {{-- Product Name --}}
    <h2 class="text-sm font-semibold leading-5 mb-2 text-gray-800">
        {{ $product->name }}
    </h2>

    {{-- Price --}}
    <div class="mb-2">
        @if(isset($product->old_price) && $product->old_price > $product->price)
        <span class="text-gray-400 line-through mr-2">
            ৳{{ $product->old_price }}
        </span>
        @endif

        <span class="text-pink-600 font-bold">
            ৳{{ $product->price }}
        </span>
    </div>

    {{-- Action Buttons --}}
    <div class="opacity-0 group-hover:opacity-100 transition duration-300 mt-2 flex z-10">

        {{-- View Details Button (ফুল-উইডথ করা হয়েছে) --}}
        <a href="/product/{{ $product->id }}"
            class="w-full bg-red-600 text-white py-2 rounded-lg font-medium hover:bg-red-700 transition-all duration-200 shadow-sm text-center text-sm flex items-center justify-center">
            View Details
        </a>

    </div>

</div>