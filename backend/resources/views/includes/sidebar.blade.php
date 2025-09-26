@if (Auth::user()->role == 'admin')
    <div class="sidebar-item">
        <a href="{{ route('home') }}" class="sidebar-link">
            <svg width="35" height="35" class="sidebar-svg">
                <use href="/img/icons.svg#icon-home"></use>
            </svg>
        </a>
        <span class="text-center sidebar-text">Homepage</span>
    </div>
    <div class="sidebar-item">
        <a href="{{ route('employees.index') }}" class="sidebar-link">
            <svg width="35" height="35" class="sidebar-svg">
                <use href="/img/icons.svg#icon-list"></use>
            </svg>
        </a>
        <span class="text-center sidebar-text">Employees list</span>
    </div>
@endif
<div class="sidebar-item">
    <a href="{{ route('calendar.index') }}" class="sidebar-link">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-calendar"></use>
        </svg>
    </a>
    <span class="text-center sidebar-text">Work schedules</span>
</div>
@if (Auth::user()->role !== 'admin')
<div class="sidebar-item">
    <a href="{{ route('user.user-vacations') }}" class="sidebar-link">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-vacation"></use>
        </svg>
    </a>
    <span class="text-center sidebar-text">Vacations</span>
</div>
<div class="sidebar-item">
    <a href="{{ route('user_page.profile') }}" class="sidebar-link">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-profile"></use>
        </svg>
    </a>
    <span class="text-center sidebar-text">Info/Documents</span>
</div>
@endif
<div class="sidebar-item">
    <a href="{{ route('profile.edit') }}" class="sidebar-link">
        <svg width="35" height="35" class="sidebar-svg">
            <use href="/img/icons.svg#icon-settings"></use>
        </svg>
    </a>
    <span class="text-center sidebar-text absolute">Settings</span>
</div>
