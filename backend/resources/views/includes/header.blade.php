<header>
    <div class="header-wrapper flex items-center">
        @if (Auth::user()->role == 'admin')
        <a href="{{ route('home') }}" class="py-[15px]">
            <img src="/img/logo.png" height="60" width="116" />
        </a>
        @else
        <a href="{{ route('user_page.profile') }}" class="py-[15px]">
            <img src="/img/logo.png" height="60" width="116" />
        </a>
        @endif


        <div class="header-auth-items flex items-center ml-auto">

            <p class="flex gap-4 items-center hidden md:flex">
                <svg width="30" height="30">
                    <use href="/img/icons.svg#icon-user"></use>
                </svg>
                @if (Auth::user()->role == "admin")
                Hello {{ Auth::user()->name }}!
                @else 
                Hello {{Auth::user()->employee->getFullNameAttribute()}}
                @endif
            </p>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf

            <button type="submit" class="button-logout flex gap-4 items-center">
                {{ __('Log Out') }}
                <svg width="30" height="30" class="svg-logout">
                    <use href="/img/icons.svg#icon-logout"></use>
                </svg>
            </button>
            </form>
        </div>

    </div>
</header>
