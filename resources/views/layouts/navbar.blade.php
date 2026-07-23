<nav class="bg-white shadow-md relative z-50">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">

        <div class="flex items-center space-x-4">
            {{-- 🌟 @click="$dispatch('toggle-sidebar')" ব্যবহার করা হয়েছে গ্লোবাল টগলের জন্য --}}
            <button @click="$dispatch('toggle-sidebar')"
                class="flex items-center space-x-2 text-blue-600 font-semibold px-4 py-2 hover:bg-blue-50 rounded-lg transition-colors duration-200 focus:outline-none">
                <i class="fa fa-bars text-lg"></i>
                <span class="text-sm">Menu</span>
                <i class="fa fa-caret-down transition-transform duration-200"
                    :class="sidebarOpen ? 'rotate-180' : ''"></i>
            </button>

            <a href="{{ route('home') }}">
                <h2 class="text-2xl font-bold text-blue-500">Sundoribox</h2>
            </a>
        </div>

        <div class="flex items-center space-x-4">
            <div class="flex space-x-2">
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-4 py-1.5 rounded-full bg-blue-500 text-white hover:bg-blue-600 text-sm">Logout</button>
                </form>
                @else
                <a href="{{ route('login') }}"
                    class="px-4 py-1.5 rounded-full bg-blue-500 text-white hover:bg-blue-600 text-sm">Login</a>
                @endauth
            </div>

            <a href="{{ route('cart.index') }}" class="relative group p-2">
                <span class="text-xl">🛒</span>
                <span id="cartCount"
                    class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                    {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                </span>
            </a>
        </div>
    </div>
</nav>