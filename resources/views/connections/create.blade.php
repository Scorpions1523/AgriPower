@extends('layouts.app')

@section('content')
<h5><i class="bi bi-plug"></i> New Connection</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('connections.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Farmer</label>
            <select name="farmer_id" class="form-select @error('farmer_id') is-invalid @enderror">
                <option value="">-- Select Farmer --</option>
                @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}" {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>{{ $farmer->name }}</option>
                @endforeach
            </select>
            @error('farmer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Power Zone</label>
            <select name="power_zone_id" class="form-select @error('power_zone_id') is-invalid @enderror">
                <option value="">-- Select Zone --</option>
                @foreach($zones as $zone)
                <option value="{{ $zone->id }}" {{ old('power_zone_id') == $zone->id ? 'selected' : '' }}>{{ $zone->name }}</option>
                @endforeach
            </select>
            @error('power_zone_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Allocated Power (kW)</label>
            <input type="number" step="0.01" name="allocated_kw" class="form-control @error('allocated_kw') is-invalid @enderror" value="{{ old('allocated_kw') }}">
            @error('allocated_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="pending">Pending</option>
                <option value="active">Active</option>
                <option value="disconnected">Disconnected</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Connection Date</label>
            <input type="date" name="connected_date" class="form-control @error('connected_date') is-invalid @enderror" value="{{ old('connected_date') }}">
            @error('connected_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-warning">Save</button>
        <a href="{{ route('connections.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
