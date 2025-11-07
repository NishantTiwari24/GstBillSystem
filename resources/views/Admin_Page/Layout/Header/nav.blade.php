<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <h3 class="m-0">Admin Panel</h3>
    </div>
    
    <ul class="list-unstyled components">
        {{-- Dashboard --}}
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        </li>

        {{-- Parties Dropdown --}}
        <li class="{{ request()->is('admin/parties*') ? 'active' : '' }}">
            <a href="#partiesSubmenu" 
               data-bs-toggle="collapse" 
               aria-expanded="{{ request()->is('admin/parties*') ? 'true' : 'false' }}" 
               class="dropdown-toggle">
                <i class="bi bi-people"></i> Parties
            </a>
            <ul class="collapse list-unstyled {{ request()->is('admin/parties*') ? 'show' : '' }}" id="partiesSubmenu">
                <li class="{{ request()->routeIs('admin.parties.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.parties.create') }}"><i class="bi bi-plus-circle"></i> Add New</a>
                </li>
                <li class="{{ request()->routeIs('admin.parties.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.parties.index') }}"><i class="bi bi-gear"></i> Manage Parties</a>
                </li>
            </ul>
        </li>

        {{-- GST Billing Dropdown --}}
        <li class="{{ request()->is('admin/billing*') ? 'active' : '' }}">
            <a href="#billingSubmenu" 
               data-bs-toggle="collapse" 
               aria-expanded="{{ request()->is('admin/billing*') ? 'true' : 'false' }}" 
               class="dropdown-toggle">
                <i class="bi bi-receipt"></i> GST Billing
            </a>
            <ul class="collapse list-unstyled {{ request()->is('admin/billing*') ? 'show' : '' }}" id="billingSubmenu">
                <li class="{{ request()->routeIs('admin.billing.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.billing.create') }}"><i class="bi bi-plus-circle"></i> Create Bill</a>
                </li>
                <li class="{{ request()->routeIs('admin.billing.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.billing.index') }}"><i class="bi bi-gear"></i> Manage Billing</a>
                </li>
            </ul>
        </li>
    </ul>
    
    <!-- Logout Button at Bottom -->
    <div class="sidebar-footer mt-auto">
        <a href="{{ route('admin.logout') }}" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

