@extends('layouts.app')

@section('content')

{{-- মূল প্রোডাক্ট পেজ কন্টেইনার --}}
<div class="max-w-[1200px] mx-auto px-4 py-8" x-data="{ 
    activeImage: '{{ asset('uploads/' . $product->image) }}',
    quantity: 1, 
    openSection: '',
    showModal: false,
    zoom: false
}">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        {{-- ১. ইমেজ সেকশন --}}
        @include('sections.product.image-gallery')

        {{-- ২. প্রোডাক্ট ইনফো এবং অন্যান্য সেকশন --}}
        <div class="flex flex-col">
            {{-- প্রোডাক্ট নাম, দাম, ইত্যাদি --}}
            @include('sections.product.info')

            {{-- ডেসক্রিপশন ড্রয়ার --}}
            @include('sections.product.description-drawer')

            {{-- রিভিউ সেকশন --}}
            @include('sections.product.reviews')

            {{-- ADD TO BAG বাটন ও মডাল --}}
            @include('sections.product.product-actions')
        </div>
    </div>
</div>

@endsection