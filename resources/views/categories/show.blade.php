@extends('layouts.app')

@section('content')

<div class="max-w-screen-2xl mx-auto px-3 md:px-5 py-8">

    {{-- Category Header --}}
    <div
        class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10 bg-white rounded-3xl p-6 shadow-sm border border-gray-100">

        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                {{ $category->name }}
            </h1>

            <div class="mt-3 h-1.5 w-20 rounded-full bg-gradient-to-r from-pink-500 to-purple-500"></div>
        </div>

        <div class="bg-gray-50 border border-gray-100 px-5 py-3 rounded-2xl">
            <span class="text-sm font-semibold text-gray-600">
                {{ $products->count() }} Products available
            </span>
        </div>

    </div>

    {{-- Sub Categories --}}
    @if($category->children && $category->children->count() > 0)

    <div class="mb-12">

        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
            <span class="w-2 h-7 bg-pink-500 rounded-full"></span>
            সাব-ক্যাটাগরিগুলো
        </h2>

        {{-- Category Name Links --}}
        <div class="flex flex-wrap gap-4">

            @foreach($category->children as $child)

            <a href="{{ route('category.show', $child->slug) }}" class="px-6 py-3 rounded-full bg-white border border-gray-100 shadow-sm
                        hover:shadow-lg hover:bg-pink-500 hover:text-white
                        transition-all duration-300 font-semibold text-gray-700">

                {{ $child->name }}

            </a>

            @endforeach

        </div>

    </div>

    {{-- Divider --}}
    <div class="flex items-center gap-4 my-12">

        <hr class="flex-1 border-gray-100">

        <span class="text-gray-400 font-medium">
            সব পণ্য
        </span>


        <hr class="flex-1 border-gray-100">

    </div>

    @endif

    {{-- Products Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 md:gap-6">

        @forelse($products as $product)

        @include('components.product-card', ['product' => $product])

        @empty
        {{-- পণ্য না থাকলে এই মেসেজটি দেখাবে --}}
        <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
            <p class="text-gray-500 font-medium">এই ক্যাটাগরিতে কোনো পণ্য খুঁজে পাওয়া যায়নি।</p>
        </div>

        @endforelse {{-- 👈 এখানে @endforelse মিসিং ছিল, যা ফিক্স করা হয়েছে --}}

    </div>

</div>

@endsection