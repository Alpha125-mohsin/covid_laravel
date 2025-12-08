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
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vaccine Name</th>
                                    <th>Manufacturer</th>
                                    <th>Total Doses</th>
                                    <th>Available Doses</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vaccines as $vaccine)
                                <tr>
                                    <td>#{{ $vaccine->id }}</td>
                                    <td>{{ $vaccine->name }}</td>
                                    <td>{{ $vaccine->manufacturer }}</td>
                                    <td>{{ $vaccine->total_doses }}</td>
                                    <td>
                                        <span class="badge bg-{{ $vaccine->available_doses > 0 ? 'success' : 'danger' }}">
                                            {{ $vaccine->available_doses }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $vaccine->status == 'available' ? 'success' : 'danger' }}">
                                            {{ ucfirst($vaccine->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" 
                                                    data-bs-target="#editModal{{ $vaccine->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.vaccines.update-status', $vaccine->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $vaccine->status == 'available' ? 'unavailable' : 'available' }}">
                                                <button type="submit" class="btn btn-{{ $vaccine->status == 'available' ? 'danger' : 'success' }}">
                                                    <i class="fas fa-{{ $vaccine->status == 'available' ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No vaccines found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $vaccines->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection