<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/dashboard') ? 'active' : '' }}" href="{{ route('patient.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/hospitals*') ? 'active' : '' }}" href="{{ route('patient.hospitals.search') }}">
        <i class="fas fa-search"></i> Search Hospitals
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/appointments*') ? 'active' : '' }}" href="{{ route('patient.appointments') }}">
        <i class="fas fa-calendar-alt"></i> My Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/test-results*') ? 'active' : '' }}" href="{{ route('patient.test-results') }}">
        <i class="fas fa-file-medical-alt"></i> Test Results
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/vaccination-records*') ? 'active' : '' }}" href="{{ route('patient.vaccination-records') }}">
        <i class="fas fa-certificate"></i> Vaccination Records
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('patient/profile*') ? 'active' : '' }}" href="{{ route('patient.profile') }}">
        <i class="fas fa-user"></i> My Profile
    </a>
</li>