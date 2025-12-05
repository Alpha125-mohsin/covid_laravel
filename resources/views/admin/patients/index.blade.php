@extends('layouts.app')

@section('title', 'Hospitals - Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-hospital me-2"></i> Hospital Management</h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hospital Name</th>
                        <th>License</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hospitals as $hospital)
                    <tr>
                        <td>{{ $hospital->id }}</td>
                        <td>{{ $hospital->hospital_name }}</td>
                        <td>{{ $hospital->license_number }}</td>
                        <td>{{ $hospital->contact_phone }}</td>
                        <td>{{ $hospital->city }}</td>
                        <td>
                            @php
                                $statusClass = '';
                                switch($hospital->status) {
                                    case 'pending': $statusClass = 'warning'; break;
                                    case 'approved': $statusClass = 'success'; break;
                                    case 'rejected': $statusClass = 'danger'; break;
                                }
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">
                                {{ ucfirst($hospital->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.hospitals.show', $hospital->id) }}" class="btn btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($hospital->status == 'pending')
                                <form action="{{ route('admin.hospitals.status', $hospital->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Approve this hospital?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.hospitals.status', $hospital->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this hospital?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-hospital fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No hospitals found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($hospitals->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $hospitals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection