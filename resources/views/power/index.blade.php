@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5><i class="bi bi-grid-3x3-gap"></i> Power Zones</h5>
    <a href="{{ route('power.create') }}" class="btn btn-primary btn-sm">+ Add Zone</a>
</div>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>#</th><th>Name</th><th>Location</th><th>Capacity (kW)</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($zones as $zone)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $zone->name }}</td>
            <td>{{ $zone->location }}</td>
            <td>{{ $zone->capacity_kw }}</td>
            <td>
                <span class="badge bg-{{ $zone->status === 'active' ? 'success' : ($zone->status === 'maintenance' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($zone->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('power.edit', $zone) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('power.destroy', $zone) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this zone?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No power zones found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
