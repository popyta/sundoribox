<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- ক্যাটাগরি হেডিং --}}
    <h1
        class="text-2xl font-bold text-gray-900 tracking-wide uppercase mb-6 pb-2 border-b-2 border-red-600 inline-block">
        {{ $category->name }}
    </h1>

    {{-- প্রোডাক্ট লিস্ট চেক --}}
    @if($products && $products->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($products as $product)
        {{-- আপনার তৈরি করা রেসপন্সিভ প্রোডাক্ট কার্ড --}}
        @include('components.product-card')
        @endforeach
    </div>

    {{-- যদি পেজিনেশন থাকে তার জন্য --}}
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    @else
    {{-- প্রোডাক্ট না থাকলে এই মেসেজ দেখাবে --}}
    <div class="text-center py-12 bg-white border border-gray-100 rounded-sm shadow-sm">
        <p class="text-gray-500 text-sm">No products found in this category.</p>
    </div>
    @endif
</div>