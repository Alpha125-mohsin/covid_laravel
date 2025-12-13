@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <!-- Change the header buttons -->
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-users"></i> Patients Management</h4>
                        <div>
                            <!-- Change this button -->
                            <a href="{{ route('admin.patients.export') }}?{{ http_build_query(request()->query()) }}"
                                class="btn btn-success">
                                <i class="fas fa-download"></i> Export CSV
                            </a>
                        </div>
                    </div>

                    <!-- Update the filter form JavaScript -->
                    <script>
                        function exportFilteredData() {
                            // Get current filter parameters
                            const form = document.getElementById('filterForm');
                            const formData = new FormData(form);
                            const params = new URLSearchParams(formData);

                            // Redirect to export URL with current filters
                            window.location.href = '{{ route("admin.patients.export") }}?' + params.toString();
                        }
                    </script>
                </div>

                <div class="card-body">
                    <!-- Include Filter -->
                    @include('admin.patients.partials.filter')

                    <!-- Patients Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Gender</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($patients as $patient)
                                <tr>
                                    <td>{{ $patient->id }}</td>
                                    <td>{{ $patient->name }}</td>
                                    <td>{{ $patient->email }}</td>
                                    <td>{{ $patient->phone }}</td>
                                    <td>{{ $patient->city ?? 'N/A' }}</td>
                                    <td>{{ $patient->state ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($patient->gender) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $patient->status == 'active' ? 'success' : 'warning' }}">
                                            {{ ucfirst($patient->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $patient->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.patients.destroy', $patient) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">No patients found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $patients->links() }}
                    </div>

                    <!-- Summary -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6>Summary</h6>
                        <p>
                            Total Patients: <strong>{{ $patients->total() }}</strong> |
                            Showing: <strong>{{ $patients->count() }}</strong> |
                            Active: <strong>{{ \App\Models\User::where('role', 'patient')->where('status', 'active')->count() }}</strong> |
                            This Page: <strong>{{ $patients->currentPage() }}/{{ $patients->lastPage() }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection