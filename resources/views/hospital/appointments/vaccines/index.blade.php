@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Vaccine Inventory Management</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('hospital.vaccines.update') }}" method="POST">
                        @csrf
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Vaccine Name</th>
                                    <th>Manufacturer</th>
                                    <th>Type</th>
                                    <th>Doses Required</th>
                                    <th>Current Stock</th>
                                    <th>Update Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vaccines as $vaccine)
                                <tr>
                                    <td>{{ $vaccine->name }}</td>
                                    <td>{{ $vaccine->manufacturer }}</td>
                                    <td>{{ $vaccine->type }}</td>
                                    <td>{{ $vaccine->doses_required }}</td>
                                    <td>
                                        {{ $hospitalVaccines->has($vaccine->id) ? $hospitalVaccines[$vaccine->id]->pivot->quantity : 0 }}
                                    </td>
                                    <td>
                                        <input type="hidden" name="vaccines[{{ $loop->index }}][vaccine_id]" value="{{ $vaccine->id }}">
                                        <input type="number" 
                                               name="vaccines[{{ $loop->index }}][quantity]" 
                                               class="form-control" 
                                               value="{{ $hospitalVaccines->has($vaccine->id) ? $hospitalVaccines[$vaccine->id]->pivot->quantity : 0 }}"
                                               min="0"
                                               style="width: 120px;">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary">Update Inventory</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection