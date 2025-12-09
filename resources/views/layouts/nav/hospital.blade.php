<li class="nav-item">
    <a class="nav-link {{ Request::is('hospital/dashboard') ? 'active' : '' }}" href="{{ route('hospital.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('hospital/patients*') ? 'active' : '' }}" href="{{ route('hospital.patients') }}">
        <i class="fas fa-users"></i> Patients
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('hospital/appointments*') ? 'active' : '' }}" href="{{ route('hospital.appointments') }}">
        <i class="fas fa-calendar-check"></i> Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('hospital/test-results*') ? 'active' : '' }}" href="{{ route('hospital.test-results') }}">
        <i class="fas fa-file-medical"></i> Test Results
    </a>
</li>
<li class="nav-item">
    <!-- <a class="nav-link {{ Request::is('hospital/vaccinations*') ? 'active' : '' }}" href="{{ route('hospital.vaccinations') }}">
        <i class="fas fa-syringe"></i> Vaccinations
    </a> -->
    <a href="{{ route('hospital.vaccinations') }}"
        class="nav-link {{ request()->routeIs('hospital.vaccinations*') ? 'active' : '' }}">
        <i class="fas fa-syringe"></i> Vaccinations
    </a>
</li>
<!-- <li class="nav-item">
    <a class="nav-link {{ Request::is('hospital/vaccines*') ? 'active' : '' }}" href="{{ route('hospital.vaccines') }}">
        <i class="fas fa-vial"></i> Vaccine Inventory
    </a>
</li> -->