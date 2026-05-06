@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5><i class="bi bi-people"></i> Farmers</h5>
    <a href="{{ route('farmers.create') }}" class="btn btn-success btn-sm">+ Register Farmer</a>
</div>

{{-- Search --}}
<form method="GET" action="{{ route('farmers.index') }}" class="mb-3">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="search" class="form-control" placeholder="Search by name, phone or address..." value="{{ $search ?? '' }}">
        <button class="btn btn-primary" type="submit">Search</button>
        @if(!empty($search))
            <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

@if(!empty($search))
    <p class="text-muted small mb-2">Showing results for "<strong>{{ $search }}</strong>" — {{ $farmers->count() }} found</p>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>Name</th><th>Phone</th><th>Address</th><th>Power Zone</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($farmers as $farmer)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $farmer->name }}</td>
            <td>{{ $farmer->phone }}</td>
            <td>{{ $farmer->address }}</td>
            <td>{{ $farmer->powerZone->name ?? '—' }}</td>
            <td>
                <a href="{{ route('farmers.edit', $farmer) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this farmer?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No farmers found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
