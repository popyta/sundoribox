@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    <h1 class="text-2xl font-bold mb-6">
        Search results for "{{ $query }}"
    </h1>

    @if($products->isEmpty())
    <p class="text-gray-500">
        No products found for "{{ $query }}".
    </p>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="border rounded-lg p-4 shadow hover:shadow-lg transition">

            @php
            // এখন image path public/uploads এর দিকে point করছে
            $imagePath = public_path('uploads/' . $product->image);
            @endphp

            @if(!empty($product->image) && file_exists($imagePath))
            <img src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}"
                class="w-full h-48 object-cover mb-2 rounded">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center mb-2 rounded">
                <span class="text-gray-400">No Image</span>
            </div>
            @endif

            <h2 class="font-semibold text-lg">
                {{ $product->name }}
            </h2>

            <p class="text-pink-500 font-bold mt-1">
                Price: {{ number_format($product->price, 2) }} ৳
            </p>

        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection