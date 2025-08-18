<header>
    <div class="header-wrapper">
    <a href="{{route('home')}}">
        <img src="/img/logo.png" height="60" width="116"/>
    </a>
    {{-- @auth --}}
       <div class="header-login-wrapper">
   <svg width="30" height="30" style="margin-right: 15px;">
    <use href="/img/icons.svg#icon-user"></use>
   </svg>
   <p class="header-user-name">Hello, Admin Admin</p>
   <p class="header-login-text">Logout
    <svg width="30" height="30">
        <use href="/img/icons.svg#icon-logout"></use>
    </svg>
   </p>
    {{-- @endauth --}}
</div>
    </div>
</header>