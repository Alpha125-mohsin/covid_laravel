@extends('layouts.app')

@section('title', 'Vaccines - Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-syringe me-2"></i> Vaccine Management</h2>
            <a href="{{ route('admin.vaccines.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add Vaccine
            </a>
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
                        <th>Name</th>
                        <th>Manufacturer</th>
                        <th>Total Doses</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vaccines as $vaccine)
                    <tr>
                        <td>{{ $vaccine->id }}</td>
                        <td>{{ $vaccine->name }}</td>
                        <td>{{ $vaccine->manufacturer }}</td>
                        <td>{{ $vaccine->total_doses }}</td>
                        <td>{{ $vaccine->available_doses }}</td>
                        <td>
                            @php
                                $statusClass = $vaccine->status == 'available' ? 'success' : 'danger';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">
                                {{ ucfirst($vaccine->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <form action="{{ route('admin.vaccines.status', $vaccine->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($vaccine->status == 'available')
                                    <input type="hidden" name="status" value="unavailable">
                                    <button type="submit" class="btn btn-warning" onclick="return confirm('Mark as unavailable?')">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                    @else
                                    <input type="hidden" name="status" value="available">
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Mark as available?')">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-syringe fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No vaccines found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($vaccines->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $vaccines->links() }}
        </div>
        @endif
    </div>
</div>
@endsection