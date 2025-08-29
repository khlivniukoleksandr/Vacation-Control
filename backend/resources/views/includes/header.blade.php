<header>
    <div class="header-wrapper">
        @if (Auth::user()->role == 'admin')
        <a href="{{ route('home') }}">
            <img src="/img/logo.png" height="60" width="116" />
        </a>
        @else
        <a href="{{ route('user_page.profile') }}">
            <img src="/img/logo.png" height="60" width="116" />
        </a>
        @endif


        <div class="header-auth-items">

            <p style="display:flex;gap:15px;align-items:center;">
                <svg width="30" height="30">
                    <use href="/img/icons.svg#icon-user"></use>
                </svg>
                Hello {{ Auth::user()->name }}!
            </p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

            <button type="submit" class="button-logout" style="display:flex;gap:10px;align-items:center;">
                {{ __('Log Out') }}
                <svg width="30" height="30" class="svg-logout">
                    <use href="/img/icons.svg#icon-logout"></use>
                </svg>
            </button>
            </form>
        </div>

    </div>
</header>
