<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/patients*') ? 'active' : '' }}" href="{{ route('admin.patients') }}">
        <i class="fas fa-users"></i> Patients
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/hospitals*') ? 'active' : '' }}" href="{{ route('admin.hospitals') }}">
        <i class="fas fa-hospital"></i> Hospitals
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/vaccines*') ? 'active' : '' }}" href="{{ route('admin.vaccines') }}">
        <i class="fas fa-syringe"></i> Vaccines
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
        <i class="fas fa-chart-bar"></i> Reports
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('admin/bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings') }}">
        <i class="fas fa-calendar-alt"></i> Bookings
    </a>
</li>