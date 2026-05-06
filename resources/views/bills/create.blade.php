@extends('layouts.app')

@section('content')
<h5><i class="bi bi-receipt"></i> Generate Bill</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('bills.store') }}" method="POST">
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
            <label class="form-label">Billing Month (YYYY-MM)</label>
            <input type="month" name="billing_month" class="form-control @error('billing_month') is-invalid @enderror" value="{{ old('billing_month') }}">
            @error('billing_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Units Consumed (kWh)</label>
            <input type="number" step="0.01" name="units_consumed" class="form-control @error('units_consumed') is-invalid @enderror" value="{{ old('units_consumed') }}">
            @error('units_consumed')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Amount (₹)</label>
            <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}">
            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
            </select>
        </div>
        <button class="btn btn-danger">Generate</button>
        <a href="{{ route('bills.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
