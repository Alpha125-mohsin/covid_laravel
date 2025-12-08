@extends('layouts.admin')

@section('title', 'Vaccine Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Vaccine Management</h5>
                    <a href="{{ route('admin.vaccines.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Vaccine
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vaccine Name</th>
                                    <th>Manufacturer</th>
                                    <th>Type</th>
                                    <th>Total Doses</th>
                                    <th>Available Doses</th>
                                    <th>Doses Required</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- In your table body -->
                                @forelse($vaccines as $vaccine)
                                <tr>
                                    <td>#{{ $vaccine->id }}</td>
                                    <td>
                                        <strong>{{ $vaccine->name }}</strong>
                                        @if($vaccine->description)
                                        <br><small class="text-muted">{{ Str::limit($vaccine->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $vaccine->manufacturer }}</td>
                                    <td>{{ $vaccine->type ?? 'N/A' }}</td>
                                    <td>{{ $vaccine->total_doses }}</td>
                                    <td>
                                        <span class="badge bg-{{ $vaccine->available_doses > 0 ? 'success' : 'danger' }}">
                                            {{ $vaccine->available_doses }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($vaccine->doses_required && $vaccine->doses_required > 0)
                                        <span class="badge bg-info">
                                            {{ $vaccine->doses_required }} dose{{ $vaccine->doses_required > 1 ? 's' : '' }}
                                        </span>
                                        @else
                                        <span class="badge bg-warning" data-bs-toggle="tooltip" title="Doses required not set">
                                            Not Set
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $vaccine->status == 'available' ? 'success' : 'danger' }}">
                                            {{ ucfirst($vaccine->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.vaccines.edit', $vaccine->id) }}"
                                                class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Status Toggle Button -->
                                            <form action="{{ route('admin.vaccines.update-status', $vaccine->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status"
                                                    value="{{ $vaccine->status == 'available' ? 'unavailable' : 'available' }}">
                                                <button type="submit" class="btn btn-{{ $vaccine->status == 'available' ? 'danger' : 'success' }}"
                                                    title="{{ $vaccine->status == 'available' ? 'Mark as Unavailable' : 'Mark as Available' }}">
                                                    <i class="fas fa-{{ $vaccine->status == 'available' ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>

                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.vaccines.destroy', $vaccine->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this vaccine?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No vaccines found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($vaccines->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $vaccines->firstItem() }} to {{ $vaccines->lastItem() }} of {{ $vaccines->total() }} vaccines
                        </div>
                        <div>
                            {{ $vaccines->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Card -->
@if(isset($vaccineStats) && $vaccines->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Vaccine Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h3 class="text-primary">{{ $vaccineStats['total_vaccines'] }}</h3>
                                <p class="text-muted mb-0">Total Vaccines</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h3 class="text-success">{{ $vaccineStats['available_vaccines'] }}</h3>
                                <p class="text-muted mb-0">Available Vaccines</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <h3 class="text-info">{{ $vaccineStats['total_doses'] }}</h3>
                                <p class="text-muted mb-0">Total Doses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <h3 class="text-warning">{{ $vaccineStats['available_doses'] }}</h3>
                                <p class="text-muted mb-0">Available Doses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .badge {
        font-size: 0.8em;
        padding: 0.35em 0.65em;
    }

    .btn-group-sm>.btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirm delete
        const deleteForms = document.querySelectorAll('form[onsubmit]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this vaccine?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush