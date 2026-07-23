@extends('layouts.app')

@section('content')
@php
// কন্ট্রোলার থেকে ডাটা পাস করা ভালো, তবে আপাতত এখান থেকে কল করলেও সমস্যা নেই
$products = \DB::table('products')->get();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h2 class="text-2xl font-bold tracking-tight text-gray-900 mb-6">Our Products</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div
            class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 flex flex-col justify-between group hover:shadow-md transition-shadow duration-200">

            <div class="w-full h-48 bg-gray-50 rounded-md overflow-hidden flex justify-center items-center p-2 mb-4">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                    class="max-h-full object-contain group-hover:scale-105 transition-transform duration-200"
                    onerror="this.src='/uploads/default.jpg'">
            </div>

            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-900 line-clamp-2 mb-1">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500 mb-2">{{ $product->category ?? 'General' }}</p>
                </div>

                <div class="flex items-center justify-between mt-3pt-2 border-t border-gray-50">
                    <span class="text-md font-bold text-red-600">Tk {{ number_format($product->price, 2) }}</span>

                    <button type="button" @click="$dispatch('open-quick-view', { 
                                id: '{{ $product->id }}', 
                                name: '{{ addslashes($product->name) }}', 
                                price: '{{ $product->price }}', 
                                image: '{{ asset($product->image) }}',
                                sku: '{{ $product->sku ?? '' }}',
                                colour: '{{ $product->colour ?? '' }}',
                                fabric: '{{ $product->fabric ?? '' }}',
                                care: '{{ $product->care ?? '' }}'
                            })"
                        class="bg-purple-50 text-purple-700 hover:bg-purple-700 hover:text-white px-3 py-1.5 text-xs font-semibold rounded transition-colors duration-200">
                        Quick View
                    </button>
                </div>
            </div>

        </div>
        @endforeach
    </div>
</div>
@endsection