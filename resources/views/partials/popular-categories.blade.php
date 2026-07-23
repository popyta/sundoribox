{{-- 🌟 সুরক্ষার জন্য মেইন চেক যোগ করা হলো, ডেটা না থাকলে সেফলি স্কিপ করবে --}}
@if(isset($categories) && count($categories) > 0)
<section class="py-16 bg-gradient-to-r from-pink-50 via-white to-purple-50">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-800">Popular Categories</h2>
            <a href="{{ route('categories.index') }}"
                class="text-pink-500 font-semibold hover:underline transition-colors duration-300">
                View All
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">

            @foreach($categories as $index => $cat)
            @php
            // ১. ইমেজ লজিক (১০০% সুরক্ষিত ও এরর-মুক্ত)
            $imagePath = 'images/category-placeholder.png';

            if(!empty($cat->image) && file_exists(public_path('storage/' . $cat->image))) {
            $imagePath = 'storage/' . $cat->image;
            } elseif (file_exists(public_path('images/category'.($index+1).'.png'))) {
            $imagePath = 'images/category'.($index+1).'.png';
            }

            // ২. স্ল্যাগ হ্যান্ডেল করা
            $slug = $cat->slug ?? Str::slug($cat->name ?? 'category');
            @endphp

            {{-- ক্যাটাগরি কার্ড --}}
            <a href="{{ route('category.show', $slug) }}"
                class="bg-white p-4 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 hover:scale-105 flex flex-col items-center group relative overflow-hidden">

                <div
                    class="absolute -top-4 -right-4 w-16 h-16 bg-pink-100 rounded-full opacity-50 group-hover:bg-purple-100 transition-colors duration-500">
                </div>
                <div
                    class="absolute -bottom-4 -left-4 w-20 h-20 bg-purple-100 rounded-full opacity-40 group-hover:bg-pink-100 transition-colors duration-500">
                </div>

                <img src="{{ asset($imagePath) }}" class="h-24 w-24 object-contain mb-3 z-10 relative"
                    alt="{{ $cat->name ?? 'Category' }}"
                    onerror="this.src='{{ asset('images/category-placeholder.png') }}'">

                <span class="font-semibold text-gray-800 text-center z-10 relative text-sm md:text-base">
                    {{ $cat->name ?? 'Category' }}
                </span>
            </a>
            @endforeach {{-- 👈 লুপ পারফেক্টলি ক্লোজড --}}

        </div>
    </div>
</section>
@endif {{-- 👈 কন্ডিশন পারফেক্টলি ক্লোজড --}}