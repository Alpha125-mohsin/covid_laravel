<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.patients*') ? 'active' : '' }}" href="{{ route('admin.patients') }}">
        <i class="fas fa-users"></i> Patients
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.hospitals*') ? 'active' : '' }}" href="{{ route('admin.hospitals') }}">
        <i class="fas fa-hospital"></i> Hospitals
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.vaccines*') ? 'active' : '' }}" href="{{ route('admin.vaccines') }}">
        <i class="fas fa-syringe"></i> Vaccines
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}" href="{{ route('admin.appointments') }}">
        <i class="fas fa-calendar-check"></i> Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
        <i class="fas fa-chart-bar"></i> Reports
    </a>
</li>