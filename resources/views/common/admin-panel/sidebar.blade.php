<nav id="sidebarMenu" class="bg-dark text-white d-flex flex-column">
    {{-- Brand --}}
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-lightning-charge-fill"></i></div>
        <div>
            <div class="brand-name">GymVerse</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
        <button class="btn btn-sm btn-outline-light ms-auto d-lg-none" id="sidebarCloseBtn">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <div class="pt-2 flex-grow-1">
        <div class="nav-section-label">Main</div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'viewAdminPanel' ? 'active' : '' }}"
                   href="{{ route('viewAdminPanel') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Services</div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'viewServiceAddForm' ? 'active' : '' }}"
                   href="{{ route('viewServiceAddForm') }}">
                    <i class="bi bi-plus-circle"></i> Add Service
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ in_array(Route::currentRouteName(), ['viewServiceList','viewServiceEditForm']) ? 'active' : '' }}"
                   href="{{ route('viewServiceList') }}">
                    <i class="bi bi-grid-3x3-gap"></i> Service List
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Members</div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'viewBookingList' ? 'active' : '' }}"
                   href="{{ route('viewBookingList') }}">
                    <i class="bi bi-calendar2-check"></i> Bookings
                    @php
                    $pending = 0;
                    if (class_exists('App\Models\Booking')) {
                        try {
                            $pending = \App\Models\Booking::where('status','pending')->count();
                        } catch (\Exception $e) {
                            $pending = 0;
                        }
                    }
                @endphp
                    @if($pending > 0)
                        <span class="badge ms-auto" style="background:var(--gym-red);">{{ $pending }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'viewUserList' ? 'active' : '' }}"
                   href="{{ route('viewUserList') }}">
                    <i class="bi bi-people"></i> Users
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Trainers</div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'viewTrainerAddForm' ? 'active' : '' }}"
                   href="{{ route('viewTrainerAddForm') }}">
                    <i class="bi bi-person-plus"></i> Add Trainer
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ in_array(Route::currentRouteName(), ['viewTrainerList','viewTrainerEditForm']) ? 'active' : '' }}"
                   href="{{ route('viewTrainerList') }}">
                    <i class="bi bi-people-fill"></i> Trainer List
                </a>
            </li>
        </ul>

        <div class="nav-section-label">Site</div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> View Website
                </a>
            </li>
        </ul>
    </div>

    {{-- User info --}}
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>
</nav>
