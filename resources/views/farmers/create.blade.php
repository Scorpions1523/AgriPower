@extends('layouts.app')

@section('content')
<h5><i class="bi bi-person-plus"></i> Register Farmer</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('farmers.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
        <button class="btn btn-success">Register</button>
        <a href="{{ route('farmers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
