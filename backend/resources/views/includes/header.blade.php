<header class="sticky top-0 z-50">
    <div class="header-wrapper flex items-center">
        @if (Auth::user()->role == 'admin')
            <a href="{{ route('home') }}" class="py-[15px]">
                <img src="/img/logo.png" height="60px" width="116px" />
            </a>
        @else
            <a href="{{ route('calendar.index') }}" class="py-[15px]">
                <img src="/img/logo.png" height="60px" width="116px" />
            </a>
        @endif


        <div class="header-auth-items flex items-center ml-auto">

            <p class="flex gap-4 items-center hidden lg:flex">
                <svg width="30" height="30">
                    <use href="/img/icons.svg#icon-user"></use>
                </svg>
                @if (Auth::user()->role == 'admin')
                    Hello {{ Auth::user()->name }}!
                @else
                    Hello {{ Auth::user()->employee->getFullNameAttribute() }}
                @endif
            </p>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf

                <button type="submit" class=" hidden lg:flex button-logout flex gap-4 items-center">
                    {{ __('Log Out') }}
                    <svg width="30" height="30" class="svg-logout">
                        <use href="/img/icons.svg#icon-logout"></use>
                    </svg>
                </button>
            </form>
        </div>
        <button id="menu-toggle-btn"
            class="lg:hidden p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200" data-menu-open="false">
            <svg width="30" height="30">
                <use href="/img/icons.svg#icon-hamburger-menu"></use>
            </svg>
        </button>
    </div>
    </div>

    {{-- Mobile-menu --}}

    <div class="flex items-center justify-between bg-white shadow-md relative">
        <nav class="hidden lg:block">
        </nav>

        <div id="mobile-menu" class="hidden absolute top-full left-0 w-full bg-white shadow-lg lg:hidden z-50">
            <nav class="flex flex-col p-4">
                <ul class="space-y-4 text-center">
                    @if (Auth::user()->role == 'admin')
                        <li>
                            <a href="{{ route('home') }}" class="block p-2 rounded-md hover:bg-gray-100">
                                Homepage</a>
                        </li>
                        <li><a href="{{ route('employees.index') }}"
                                class="block p-2 rounded-md hover:bg-gray-100">Employees list</a></li>
                    @endif
                    <li><a href="{{ route('calendar.index') }}" class="block p-2 rounded-md hover:bg-gray-100">Work
                            schedules</a></li>
                    @if (Auth::user()->role !== 'admin')
                        <li><a href="{{ route('user.user-vacations') }}"
                                class="block p-2 rounded-md hover:bg-gray-100">Vacations</a></li>
                        <li><a href="{{ route('user_page.profile') }}"
                                class="block p-2 rounded-md hover:bg-gray-100">Info/Documents</a></li>
                    @endif
                    <li><a href="{{ route('profile.edit') }}"
                            class="block p-2 rounded-md hover:bg-gray-100">Settings</a></li>
                </ul>
            </nav>
            <div class="p-4 border-t border-gray-200 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-1/4 text-left p-2 rounded-md bg-red-500 text-white hover:bg-red-600 text-center">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const menuToggleBtn = document.getElementById('menu-toggle-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = menuToggleBtn.querySelector('use');

        menuToggleBtn.addEventListener('click', function() {

            mobileMenu.classList.toggle('hidden');


            const isMenuOpen = !mobileMenu.classList.contains('hidden');

            if (isMenuOpen) {

                menuIcon.setAttribute('href', '/img/icons.svg#icon-close');
            } else {

                menuIcon.setAttribute('href', '/img/icons.svg#icon-hamburger-menu');
            }
        });

        document.addEventListener('click', function(event) {
            const isClickInsideMenu = mobileMenu.contains(event.target);
            const isClickOnToggleBtn = menuToggleBtn.contains(event.target);

            if (!isClickInsideMenu && !isClickOnToggleBtn && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');

                menuIcon.setAttribute('href', '/img/icons.svg#icon-hamburger-menu');
            }
        });
    });
</script>
