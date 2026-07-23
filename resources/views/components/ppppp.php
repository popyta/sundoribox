@extends('layouts.app')

@section('content')

<div class="max-w-[1200px] mx-auto px-4 py-8" x-data="{ 
    activeImage: '{{ asset('uploads/' . $product->image) }}',
    quantity: 1, 
    openSection: '',
    showModal: false,
    zoom: false 
}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                {{-- বাম পাশ: ইমেজ সেকশন --}}
                <div class="relative bg-gray-50 p-8 flex flex-col items-center justify-center border border-gray-100">
                        <div class="w-full h-[400px] flex items-center justify-center overflow-hidden cursor-zoom-in"  
                              @mouseover="zoom = true" @mouseleave="zoom = false">
                                <img :src="activeImage" alt="{{ $product->name }}"                    
                    class="max-h-[380px] w-auto object-contain transition-transform duration-500"                    
                    :class="zoom ? 'scale-125' : 'scale-100'">
                            </div>

                        <button class="absolute left-4 text-gray-400 text-2xl hover:text-black">❮</button>
                        <button class="absolute right-4 text-gray-400 text-2xl hover:text-black">❯</button>
                        <div class="absolute bottom-4 flex gap-2">
                                <div class="w-2 h-2 rounded-full bg-orange-600"></div>
                                <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                                <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                            </div>
                    </div>

                {{-- ডান পাশ: প্রোডাক্ট ইনফো --}}
                <div class="flex flex-col">
                        <h1 class="text-2xl font-normal text-gray-900 mb-2">{{ $product->name }}</h1>
                        <p class="text-lg font-medium text-gray-800 mb-6">Tk {{ number_format($product->price, 2) }}</p>

                        {{-- কোয়ান্টিটি --}}
                        <div class="mb-6">
                                <span class="block text-sm font-medium mb-2">Quantity</span>
                                <div class="flex border border-gray-300 w-32">
                                        <button @click="quantity > 1 ? quantity-- : 1"
                        class="px-4 py-2 hover:bg-gray-100">-</button>
                                        <span class="px-4 py-2 border-x w-full text-center" x-text="quantity"></span>
                                        <button @click="quantity < 5 ? quantity++ : 5"
                        class="px-4 py-2 hover:bg-gray-100">+</button>
                                    </div>
                            </div>

                        {{-- লিস্ট সেকশন --}}
                        <div class="flex justify-between items-center py-4 border-b border-gray-300">
                                <span class="text-sm font-semibold uppercase tracking-wide">Product Code</span>
                                <span                    
                    class="text-sm font-medium text-gray-800 bg-gray-100 px-3 py-1 rounded">ARC-{{ 1000 + $product->id }}</span>
                            </div>




                        {{-- Parent Container --}}
                        <div x-data="{ openSection: '' }">

                                {{-- Trigger Button --}}
                                <div @click="openSection = 'drawer'"                    
                    class="flex justify-between items-center py-5 border-b border-gray-200 cursor-pointer group hover:bg-gray-50 transition-all duration-300">
                                        <span
                        class="text-sm font-bold uppercase tracking-widest text-gray-800 group-hover:text-black">
                                                পণ্যের বিবরণ
                                            </span>
                                        <span
                        class="text-gray-400 group-hover:translate-x-1 transition-transform duration-200">❯</span>
                                    </div>

                                {{-- Side Drawer --}}
                                <div x-show="openSection === 'drawer'"
                    x-transition:enter="transition ease-out duration-300"                    
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"                  
                      x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"    
                                    x-transition:leave-end="translate-x-full"                    
                    class="fixed inset-y-0 right-0 z-[100] w-full md:w-[450px] bg-white shadow-2xl p-8 overflow-y-auto"
                                        x-cloak>

                                        {{-- Header --}}
                                        <div class="flex justify-between items-center mb-10">
                                                <h2 class="text-2xl font-extrabold uppercase tracking-tighter">বিস্তারিত
                        </h2>
                                                <button @click="openSection = ''"                            
                            class="text-3xl text-gray-400 hover:text-black transition">&times;</button>
                                            </div>

                                        {{-- Content --}}
                                        <div class="text-sm text-gray-700 leading-relaxed space-y-8">

                                                {{-- ডাটা না থাকলে এই মেসেজটি দেখাবে --}}
                                                @if(empty($product->description) && empty($product->ingredients) &&
                        empty($product->usage) &&
                                                empty($product->net_weight) && empty($product->care))
                                                <div
                            class="p-4 bg-red-50 text-red-700 rounded-md border border-red-200 text-center">
                                                        <p class="font-bold">তথ্য পাওয়া যায়নি!</p>
                                                        <p class="text-xs mt-2">ডাটাবেসে এই প্রোডাক্টের জন্য কোনো বিবরণ
                                বা তথ্য ইনপুট দেওয়া নেই।
                                                                অনুগ্রহ করে ডাটাবেস চেক করুন।</p>
                                                    </div>
                                                @endif

                                                {{-- Product Description --}}
                                                @if(!empty($product->description))
                                                <div>
                                                        <h4                                
                                class="font-black uppercase text-[12px] tracking-[0.2em] text-gray-900 mb-3 border-b pb-2">
                                                                পণ্যের বিবরণ</h4>
                                                        <p class="text-gray-600 leading-7 text-justify">
                                {{ $product->description }}</p>
                                                    </div>
                                                @endif

                                                {{-- Ingredients & Usage --}}
                                                @if(!empty($product->ingredients) || !empty($product->usage))
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                                        @if(!empty($product->ingredients))
                                                        <div class="bg-gray-50 p-4 rounded-md">
                                                                <h4                                    
                                    class="font-black uppercase text-[11px] tracking-widest text-gray-900 mb-2 flex items-center">
                                                                        <span
                                        class="w-1.5 h-1.5 bg-black rounded-full mr-2"></span> উপাদান
                                                                    </h4>
                                                                <p class="text-gray-600 text-xs">
                                    {{ $product->ingredients }}</p>
                                                            </div>
                                                        @endif
                                                        @if(!empty($product->usage))
                                                        <div class="bg-gray-50 p-4 rounded-md">
                                                                <h4                                    
                                    class="font-black uppercase text-[11px] tracking-widest text-gray-900 mb-2 flex items-center">
                                                                        <span
                                        class="w-1.5 h-1.5 bg-black rounded-full mr-2"></span> ব্যবহারের নিয়ম
                                                                    </h4>
                                                                <p class="text-gray-600 text-xs">{{ $product->usage }}
                                </p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif

                                                {{-- Specs --}}
                                                @if(!empty($product->net_weight) || !empty($product->care))
                                                <div class="pt-2">
                                                        <h4
                                class="font-black uppercase text-[12px] tracking-[0.2em] text-gray-900 mb-5">পণ্যের
                                                                বৈশিষ্ট্য</h4>
                                                        <div class="space-y-3">
                                                                @if(!empty($product->net_weight))
                                                                <div
                                    class="flex justify-between items-center py-3 border-b border-gray-100 px-2">
                                                                        <span class="text-gray-500 font-medium">নিট
                                        ওজন</span>
                                                                        <span
                                        class="font-bold text-gray-900">{{ $product->net_weight }}</span>
                                                                    </div>
                                                                @endif
                                                                @if(!empty($product->care))
                                                                <div
                                    class="flex justify-between items-center py-3 border-b border-gray-100 px-2">
                                                                        <span
                                        class="text-gray-500 font-medium">যত্ন</span>
                                                                        <span                                        
                                        class="text-sm font-semibold text-gray-700 text-right">{{ $product->care }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                    </div>
                                                @endif

                                            </div>
                                    </div>

                                {{-- Overlay --}}
                                <div x-show="openSection === 'drawer'" @click="openSection = ''"                    
                    class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[90]" x-cloak>
                                    </div>
                            </div>

                        <div class="max-w-7xl mx-auto py-10 px-4">
                                <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>

                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                                       
                    <!-- বাম পাশ: ফর্ম ও রিভিউ লিস্ট -->
                                        <div class="lg:col-span-2 space-y-8">

                                               
                        <!-- রিভিউ ফর্ম -->
                                                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                                                        <h3 class="font-bold mb-4">Write a Review</h3>
                                                        <form action="{{ route('review.store') }}" method="POST"
                                enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="product_id"
                                    value="{{ $product->id }}">

                                                                <div class="grid grid-cols-2 gap-4 mb-4">
                                                                        <div>
                                                                                <label
                                            class="block text-xs font-bold text-gray-700 mb-1">Your Rating *</label>
                                                                                <select name="rating"
                                            class="w-full border border-gray-300 p-2 rounded text-sm">
                                                                                        <option value="5">★★★★★</option>
                                                                                        <option value="4">★★★★</option>
                                                                                        <option value="3">★★★</option>
                                                                                    </select>
                                                                            </div>
                                                                        <div>
                                                                                <label
                                            class="block text-xs font-bold text-gray-700 mb-1">Your Name *</label>
                                                                                <input type="text" name="name"          
                                                                             
                                            class="w-full border border-gray-300 p-2 rounded text-sm" required>
                                                                            </div>
                                                                    </div>

                                                                <label
                                    class="block text-xs font-bold text-gray-700 mb-1">Your Review *</label>
                                                                <textarea name="comment"
                                    class="w-full border border-gray-300 p-2 rounded text-sm mb-4"                      
                                                  rows="3" required></textarea>

                                                                <div class="flex justify-between items-center">
                                                                        <input type="file" name="review_image"
                                        class="text-xs">
                                                                        <button type="submit"                          
                                                     
                                        class="bg-pink-600 text-white px-6 py-2 rounded font-bold text-sm">Submit
                                                                                Review</button>
                                                                    </div>
                                                            </form>
                                                    </div>

                                               
                        <!-- রিভিউ লিস্ট -->
                                                <div class="space-y-6">
                                                        @foreach($product->reviews as $review)
                                                        <div class="border-b border-gray-100 pb-6">
                                                                <div class="flex items-center gap-3 mb-2">
                                                                        <div                                        
                                        class="w-8 h-8 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center font-bold text-xs">
                                                                                {{ substr($review->name, 0, 1) }}
                                                                            </div>
                                                                        <div>
                                                                                <p class="font-bold text-sm">
                                            {{ $review->name }} <span                                                
                                                class="text-[9px] bg-green-100 text-green-700 px-1 rounded ml-1">Verified
                                                                                                Buyer</span></p>
                                                                                <div
                                            class="text-yellow-400 text-[10px]">
                                                                                        @for($i=1; $i<=$review->rating;
                                                $i++) ★ @endfor
                                                                                        </div>
                                                                            </div>
                                                                    </div>
                                                                <p class="text-sm text-gray-700 mb-2">
                                    {{ $review->comment }}</p>

                                                               
                                <!-- রিঅ্যাকশন ও রিপ্লাই সেকশন -->
                                                                <div class="flex flex-col gap-3 mb-3">
                                                                        <div class="flex items-center gap-2">
                                                                                <span
                                            class="text-[10px] font-bold text-gray-500 mr-1">React:</span>
                                                                                @foreach(['like' => '👍', 'love' =>
                                        '❤️', 'sad' => '😢', 'angry' => '😡'] as
                                                                                $type => $emoji)
                                                                                <form
                                            action="{{ route('review.react', $review->id) }}" method="POST">
                                                                                        @csrf
                                                                                        <input type="hidden" name="type"
                                                value="{{ $type }}">
                                                                                        <button type="submit"          
                                                                                     
                                                class="text-xs border border-gray-200 px-2 py-1 rounded-full hover:bg-pink-50 transition-all">
                                                                                                {{ $emoji }} <span      
                                                                                                 
                                                    class="text-[9px] text-gray-600 font-bold">{{ $review->reactions()->where('type', $type)->count() }}</span>
                                                                                            </button>
                                                                                    </form>
                                                                                @endforeach
                                                                            </div>

                                                                        <div x-data="{ openReply: false }">
                                                                                <button @click="openReply = !openReply"
                                                                                       
                                            class="text-[10px] font-bold text-pink-600 hover:underline uppercase">Reply
                                                                                        to Review</button>
                                                                                <div x-show="openReply" class="mt-2"
                                            style="display: none;">
                                                                                        <form
                                                action="{{ route('review.reply', $review->id) }}" method="POST">
                                                                                                @csrf
                                                                                                <textarea
                                                    name="seller_response"                                              
                                                          class="w-full border p-2 text-xs rounded"                    
                                                                                   
                                                    placeholder="Write a response..."></textarea>
                                                                                                <button type="submit"  
                                                                                                     
                                                    class="bg-black text-white px-3 py-1 mt-1 text-[10px] rounded">Post
                                                                                                       
                                                    Response</button>
                                                                                            </form>
                                                                                    </div>
                                                                            </div>
                                                                    </div>

                                                                @if($review->seller_response)
                                                                <div
                                    class="bg-pink-50 p-3 rounded text-xs border-l-4 border-pink-300 mt-2">
                                                                        <p
                                        class="font-bold text-pink-600 uppercase mb-1">Seller Response</p>
                                                                        {{ $review->seller_response }}
                                                                    </div>
                                                                @endif
                                                           
                            </div>
                                                        @endforeach
                                                    </div>
                                           
                    </div>

                                       
                    <!-- ডান পাশ: সামারি ও সাইডবার প্যানেল -->
                                        <div class="lg:col-span-1 space-y-6">
                                               
                        <!-- Rating Summary -->
                                                <div class="border border-gray-200 rounded-lg p-5 shadow-sm">
                                                        <h4 class="font-bold mb-2">Rating Summary</h4>
                                                        <div class="text-4xl font-bold">4.2</div>
                                                        <div class="text-yellow-400 mb-4">★★★★★</div>
                                                        <p class="text-xs text-gray-500 mb-4">
                                ({{ $product->reviews->count() }} Reviews)</p>
                                                        <div class="space-y-2">
                                                                @foreach([5,4,3,2,1] as $s)
                                                                <div class="flex items-center gap-2 text-[10px]">
                                                                        <span class="w-12">{{ $s }} Stars</span>
                                                                        <div
                                        class="flex-1 h-2 bg-gray-100 rounded-full">
                                                                                <div
                                            class="h-full bg-yellow-400 w-full rounded-full"></div>
                                                                            </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                    </div>

                                               
                        <!-- Product Summary Sidebar -->
                                                <div
                            class="border border-gray-200 rounded-lg p-5 shadow-sm sticky top-5">
                                                        <h4 class="font-bold text-sm mb-3">Product Summary</h4>
                                                        <img src="{{ asset($product->image) }}"
                                class="w-full h-32 object-cover rounded mb-3">
                                                        <p class="font-bold text-sm">{{ $product->name }}</p>
                                                        <p class="text-pink-600 font-bold mb-3">${{ $product->price }}
                            </p>
                                                        <button
                                class="w-full bg-pink-600 text-white py-2 rounded font-bold text-sm">View
                                                                Product</button>
                                                    </div>
                                           
                    </div>
                                   
                </div>
                            </div>



                        {{-- বাটন সেকশন --}}
                        <div class="flex gap-2 mt-6">
                                <button @click="showModal = true"                    
                    class="flex-grow bg-black text-white py-3 uppercase text-sm font-bold hover:bg-gray-800 transition">
                                        ADD TO BAG
                                    </button>
                                <button class="border border-gray-300 px-4 py-3 text-lg hover:bg-gray-100">♡</button>
                                <button class="border border-gray-300 px-4 py-3 text-lg hover:bg-gray-100">⚲</button>
                            </div>
                    </div>
            </div>

        {{-- পপআপ মডাল --}}
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        x-cloak>
                <div class="bg-white p-6 max-w-lg w-full relative shadow-xl">
                        <h2 class="text-lg font-bold mb-4 uppercase">Product Successfully Added To Your Bag.</h2>
                        <div class="flex gap-4 mb-6">
                                <img src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}"        
                                class="w-20 h-20 object-cover border border-gray-200">
                                <div>
                                        <p class="font-bold text-sm">Product Name: {{ $product->name }}</p>
                                        <p class="text-xs text-gray-600">Quantity: <span x-text="quantity"></span></p>
                                        <p class="text-sm font-bold mt-1">SubTotal: Tk <span                            
                            x-text="(quantity * {{ $product->price }}).toFixed(2)"></span></p>
                                    </div>
                            </div>
                        <div class="flex gap-2">
                                <button @click="showModal = false"                    
                    class="flex-grow bg-black text-white py-3 text-sm uppercase hover:bg-gray-800">Continue
                                        Shopping</button>
                                <a href="{{ route('cart.index') }}"                    
                    class="flex-grow bg-black text-white py-3 text-sm uppercase text-center hover:bg-gray-800">Go
                                        To
                                        Bag</a>
                            </div>
                    </div>
            </div>
</div>
@endsection