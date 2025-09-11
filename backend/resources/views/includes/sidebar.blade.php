        
        @if (Auth::user()->role == 'admin')
        <a href="{{route('home')}}">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-home"></use>
        </svg>
        </a>
        <a href="{{route('employees.index')}}">
            <svg width="35" height="35" class="sidebar-svg">
                <use href="/img/icons.svg#icon-list"></use>
            </svg>
        </a>
        @endif
        <a href="{{ route('calendar.index') }}">
            <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-calendar"></use>
        </svg>
        </a>
        <a href="{{ route('profile.edit') }}">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-settings"></use>
        </svg>
        </a>