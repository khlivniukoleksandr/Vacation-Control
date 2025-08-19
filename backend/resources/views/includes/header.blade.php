<header>
    <div class="header-wrapper">
    <a href="{{route('home')}}">
        <img src="/img/logo.png" height="60" width="116"/>
    </a>
    @auth
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 px-4 py-2 flex justify-end">
    <div class="relative">
        <button @click="open = !open"
            class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none">
            {{ Auth::user()->name }}
            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-width="2" d="M6 8l4 4 4-4" />
            </svg>
        </button>

        <div x-show="open" @click.outside="open = false"
            class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50">
            <a href="{{ route('profile.edit') }}"
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('Profile') }}
            </a>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    {{ __('Log Out') }}
                </button>
            </form>
            @endauth
        </div>
    </div>
</nav>

    @endauth
</div>
    </div>
</header>