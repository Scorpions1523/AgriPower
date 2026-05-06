@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5><i class="bi bi-plug"></i> Connections</h5>
    <a href="{{ route('connections.create') }}" class="btn btn-warning btn-sm">+ New Connection</a>
</div>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>#</th><th>Farmer</th><th>Power Zone</th><th>Allocated (kW)</th><th>Status</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($connections as $conn)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $conn->farmer->name }}</td>
            <td>{{ $conn->powerZone->name }}</td>
            <td>{{ $conn->allocated_kw }}</td>
            <td>
                <span class="badge bg-{{ $conn->status === 'active' ? 'success' : ($conn->status === 'pending' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($conn->status) }}
                </span>
            </td>
            <td>{{ $conn->connected_date }}</td>
            <td>
                <a href="{{ route('connections.edit', $conn) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('connections.destroy', $conn) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this connection?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">No connections found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
