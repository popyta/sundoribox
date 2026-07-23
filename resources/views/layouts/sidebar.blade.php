<aside x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full" @click.away="sidebarOpen = false"
    class="fixed left-0 top-16 w-64 bg-white border-r h-screen z-40 overflow-y-auto shadow-lg" style="display: none;">

    <div x-data="{
        openId: null,
        init() {
            let currentPath = window.location.pathname;
            let categories = {{ json_encode($categories ?? []) }};
            categories.forEach(cat => {
                if (currentPath.includes(cat.slug)) { this.openId = cat.id; }
                if (cat.children) {
                    cat.children.forEach(sub => {
                        if (currentPath.includes(sub.slug)) { this.openId = cat.id; }
                    });
                }
            });
        }
    }" class="py-4">

        {{-- 🌟 ফিল্টার করা হয়েছে: শুধুমাত্র মেইন ক্যাটাগরিগুলো (যাদের parent_id নেই) লুপ হবে --}}
        @foreach(($categories ?? [])->where('parent_id', null) as $cat)
        <div class="border-b last:border-0 border-gray-100">

            {{-- মেইন ক্যাটাগরি রো --}}
            <div @click="
                    @if($cat->children && $cat->children->count() > 0)
                        openId = (openId == {{ $cat->id }}) ? null : {{ $cat->id }}
                    @else
                        window.location.href = '{{ route('category.show', $cat->slug) }}'
                    @endif
                 "
                class="flex items-center justify-between px-5 py-3 cursor-pointer transition-all duration-200 select-none"
                :class="openId == {{ $cat->id }} || window.location.pathname.includes('{{ $cat->slug }}') ? 'bg-purple-50 text-purple-700 font-bold' : 'text-gray-800 hover:bg-gray-50'">

                <span class="text-[14px] font-medium tracking-wide">{{ $cat->name }}</span>

                @if($cat->children && $cat->children->count() > 0)
                <i class="fa fa-chevron-down text-[10px] transition-transform duration-300 text-gray-400"
                    :class="openId == {{ $cat->id }} ? 'rotate-180 text-purple-600' : ''"></i>
                @endif
            </div>

            {{-- সাব-ক্যাটাগরি বক্স (ড্রপডাউন) --}}
            @if($cat->children && $cat->children->count() > 0)
            <div x-show="openId == {{ $cat->id }}" x-collapse x-cloak
                class="bg-gray-50 border-l-4 border-purple-400/40 py-1">

                @foreach($cat->children as $sub)
                <a href="{{ route('category.show', $sub->slug) }}"
                    class="block py-2 pl-10 pr-4 text-[13px] text-gray-600 hover:text-purple-700 hover:bg-purple-100/40 transition-colors font-normal"
                    :class="window.location.pathname.includes('{{ $sub->slug }}') ? 'text-purple-700 font-semibold bg-purple-50' : ''">
                    {{ $sub->name }}
                </a>
                @endforeach

            </div>
            @endif

        </div>
        @endforeach

    </div>
</aside>