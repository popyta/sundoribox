@extends('layouts.app')

@section('content')

@php
$cart = session('cart', []);
@endphp

<div class="max-w-7xl mx-auto p-6">
    {{-- MY BAG এবং CHECKOUT হেডার গ্যাপ সহ --}}
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-xl font-bold uppercase">your ({{ count($cart) }} cart)</h1>

    </div>

    @if(count($cart) > 0)
    {{-- গ্রিড গ্যাপ ১৬ এবং কলাম ৪টি (চেকআউট বড় দেখাবে) --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-16">

        {{-- বাম পাশ: কার্ট আইটেম (৩ কলাম জায়গা নিবে) --}}
        <div class="lg:col-span-3">
            @foreach($cart as $id => $item)
            <div class="flex gap-6 border-b pb-8 mb-8">
                <img src="{{ asset('uploads/'.$item['image']) }}" class="w-32 h-32 object-contain border"
                    alt="{{ $item['name'] }}">

                <div class="flex-grow">
                    <div class="flex justify-between font-bold mb-1">
                        <h2>{{ $item['name'] }}</h2>
                        <span>Tk {{ number_format($item['price'], 2) }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">In Stock</p>

                    <div class="text-sm mb-3">Quantity</div>
                    <div class="flex items-center border w-fit mb-4">
                        <button class="px-3 py-1 border-r"
                            onclick="updateCart({{ $id }}, {{ $item['quantity'] - 1 }})">-</button>
                        <span class="px-4">{{ $item['quantity'] }}</span>
                        <button class="px-3 py-1 border-l"
                            onclick="updateCart({{ $id }}, {{ $item['quantity'] + 1 }})">+</button>
                    </div>

                    <div class="text-sm underline">
                        <a href="#">Gift Wrap</a> | <button onclick="removeCart({{ $id }})"
                            class="hover:text-red-600">Remove</button>
                    </div>
                </div>
            </div>
            @endforeach

            <a href="{{ route('home') }}"
                class="bg-black text-white px-8 py-3 font-bold uppercase text-sm inline-block">Continue Shopping</a>
        </div>

        {{-- ডান পাশ: চেকআউট সেকশন (১ কলাম, কিন্তু লজিক্যাল কলাম ৩ এর সাথে কম্পেয়ার করলে এটি বড় দেখাবে) --}}
        <div class="lg:col-span-1">
            <div class="sticky top-6">
                @include('sections.product.checkout')
            </div>
        </div>

    </div>
    @else
    <p class="text-center py-10 text-gray-500">Your cart is empty.</p>
    @endif
</div>

{{-- স্ক্রিপ্টগুলো আগের মতোই থাকবে --}}
<script>
function updateCart(id, quantity) {
    quantity = Math.max(1, Math.min(5, quantity));
    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id: id,
            quantity: quantity
        })
    }).then(() => location.reload());
}

function removeCart(id) {
    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id: id
        })
    }).then(() => location.reload());
}
</script>

@endsection