@extends('layouts.app')

@section('content')
<div class="max-w-screen-2xl mx-auto px-4 py-8 bg-gray-50">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ১. ইমেজ গ্যালারি (বামে) --}}
        <div class="lg:w-[35%] bg-white p-4 rounded-3xl shadow-sm">
            <img src="{{ asset('uploads/'.$product->image) }}"
                class="w-full h-auto object-contain aspect-square rounded-2xl border border-gray-100 mb-4">
            <div class="flex gap-2">
                <img src="{{ asset('uploads/'.$product->image) }}"
                    class="w-16 h-16 border-2 border-pink-500 rounded-lg p-1">
            </div>
        </div>

        {{-- ২. প্রোডাক্ট ইনফো (মাঝখানে) --}}
        <div class="lg:w-[40%] bg-white p-6 rounded-3xl shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
            <div class="flex items-center gap-4 mb-6">
                <div class="flex text-yellow-400 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <span class="text-xs text-sky-500 hover:underline cursor-pointer">Ratings 2396</span>
            </div>
            <div class="text-4xl font-black text-pink-600 mb-2">৳ {{ $product->price }}</div>
            <div class="flex items-center gap-2 mb-8">
                <span class="text-gray-400 line-through text-sm font-bold">৳ {{ $product->price + 100 }}</span>
                <span class="text-gray-900 text-sm font-bold">-19%</span>
            </div>
            <div class="flex gap-4">
                <button
                    class="flex-1 bg-sky-400 hover:bg-sky-500 text-white font-bold py-4 rounded-xl transition-all">Buy
                    Now</button>
                <button
                    class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-xl transition-all">Add
                    to Cart</button>
            </div>
        </div>

        {{-- ৩. ডেলিভারি এবং সেলার (ডানে) --}}
        <div class="lg:w-[25%] space-y-4">
            <div class="bg-white p-5 rounded-3xl border border-gray-100 text-sm">
                <h4 class="text-[10px] font-black text-gray-400 uppercase mb-4 tracking-widest">Delivery Options</h4>
                <div class="flex gap-3 mb-4">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                    <div>
                        <p class="font-bold text-gray-800 leading-tight">Dhaka, Dhaka North, Banani</p><button
                            class="text-sky-500 font-bold text-[10px]">CHANGE</button>
                    </div>
                </div>
                <div class="flex justify-between items-start border-t pt-4">
                    <div class="flex gap-3"><i class="fas fa-truck text-gray-400"></i>
                        <div>
                            <p class="font-bold">Standard Delivery</p>
                            <p class="text-[10px] text-gray-400">Guaranteed by 13-18 Apr</p>
                        </div>
                    </div>
                    <span class="font-bold text-gray-800">৳ 88</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-gray-100 text-sm">
                <div class="flex justify-between items-center mb-4">
                    <p class="text-xs text-gray-400">Sold by</p><button
                        class="text-sky-500 font-bold text-[10px] uppercase">Chat Now</button>
                </div>
                <h5 class="font-black text-gray-800 text-lg">Blue Shell</h5>
                <div class="grid grid-cols-3 gap-2 text-center mt-4 border-t pt-4">
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold">Ratings</p>
                        <p class="font-black text-lg">91%</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold">On Time</p>
                        <p class="font-black text-lg">98%</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold">Response</p>
                        <p class="font-black text-lg">99%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ৪. রেটিং এবং রিভিউ সেকশন (নিচে) --}}
    <div class="mt-12 bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-50">
        <h3 class="text-xl font-black text-gray-800 mb-10">Ratings & Reviews</h3>
        <div class="flex flex-col md:flex-row items-center gap-12 mb-12 border-b pb-12">
            <div class="text-center">
                <h2 class="text-6xl font-black text-gray-900">4.4<span class="text-xl text-gray-300">/5</span></h2>
                <div class="flex justify-center text-yellow-400 my-3 text-lg"><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i></div>
                <p class="text-gray-400 font-bold text-xs">2396 Ratings</p>
            </div>
            <div class="flex-1 w-full space-y-2">
                @foreach([5, 4, 3, 2, 1] as $star)
                <div class="flex items-center gap-4 text-[10px] font-bold text-gray-500">
                    <span class="w-2">{{ $star }}</span>
                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-400" style="width: {{ $star == 5 ? '80%' : '15%' }}"></div>
                    </div>
                    <span class="w-10 text-right">{{ $star == 5 ? '1724' : '149' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- রিভিউ কমেন্ট --}}
        <div class="space-y-10">
            <div class="border-b border-gray-50 pb-8">
                <div class="flex justify-between mb-4">
                    <div>
                        <div class="flex text-yellow-400 text-[10px] mb-1"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="font-black text-gray-800">prite R. <span
                                class="text-green-500 text-[10px] ml-3 italic font-normal">Verified Purchase</span></p>
                    </div>
                    <span class="text-[10px] text-gray-400 font-bold uppercase">14 May 2024</span>
                </div>
                <p class="text-gray-600 text-sm mb-6 leading-relaxed">অনেক ভালো লাগছে রিং গুলো দেখে। সেলারের ব্যবহার
                    ভালো ছিল। আর রিংগুলো খুবই কিউট। 🥰🥰</p>
                <div class="flex gap-2 mb-6">
                    <img src="{{ asset('images/review1.jpg') }}"
                        class="w-20 h-20 object-cover rounded-xl border border-gray-100">
                </div>
                <div class="bg-pink-50 p-4 rounded-2xl border border-pink-100 inline-block">
                    <p class="text-[10px] font-bold text-pink-500 mb-1"><i class="fas fa-store mr-2"></i>Seller Response
                    </p>
                    <p class="text-sm text-gray-700">Alhamdulillah 🥰</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection