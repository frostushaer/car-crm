<aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="site logo" class="light-logo">
            <img src="{{ asset('assets/images/logo-light.png') }}" alt="site logo" class="dark-logo">
            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="site logo" class="logo-icon">
        </a>
    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            <!-- Core -->
            <li class="sidebar-menu-group-title">Core</li>
            <li>
                <a href="{{ route('dashboard') }}">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customers.index') }}">
                    <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                    <span>Customers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('documents.index') }}">
                    <iconify-icon icon="heroicons:document" class="menu-icon"></iconify-icon>
                    <span>Documents</span>
                </a>
            </li>
            <!-- Operations -->
            <li class="sidebar-menu-group-title">Operations</li>
            <li>
                <a href="{{ route('vehicles.index') }}">
                    <iconify-icon icon="solar:bus-outline" class="menu-icon"></iconify-icon>
                    <span>Vehicles</span>
                </a>
            </li>
            <li>
                <a href="{{ route('bookings.index') }}">
                    <iconify-icon icon="solar:calendar-outline" class="menu-icon"></iconify-icon>
                    <span>Bookings</span>
                </a>
            </li>
            <li>
                <a href="{{ route('agreements.index') }}">
                    <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
                    <span>Agreements</span>
                </a>
            </li>
            <li>
                <a href="{{ route('assignments.index') }}">
                    <iconify-icon icon="solar:clipboard-list-outline" class="menu-icon"></iconify-icon>
                    <span>Assignments</span>
                </a>
            </li>
            <!-- Analytics & System -->
            <li class="sidebar-menu-group-title">Analytics & System</li>
            <li>
                <a href="{{ route('reports.index') }}">
                    <iconify-icon icon="solar:pie-chart-outline" class="menu-icon"></iconify-icon>
                    <span>Reports</span>
                </a>
            </li>
            <li>
                <a href="{{ route('notifications.index') }}">
                    <iconify-icon icon="iconoir:bell" class="menu-icon"></iconify-icon>
                    <span>Notifications</span>
                </a>
            </li>
            <li>
                <a href="{{ route('settings.index') }}">
                    <iconify-icon icon="icon-park-outline:setting-two" class="menu-icon"></iconify-icon>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>