@extends('layouts.app')

@section('content')
<h5><i class="bi bi-pencil"></i> Edit Bill</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('bills.update', $bill) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Farmer</label>
            <select name="farmer_id" class="form-select">
                @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}" {{ $bill->farmer_id == $farmer->id ? 'selected' : '' }}>{{ $farmer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Billing Month</label>
            <input type="month" name="billing_month" class="form-control" value="{{ old('billing_month', $bill->billing_month) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Units Consumed (kWh)</label>
            <input type="number" step="0.01" name="units_consumed" class="form-control" value="{{ old('units_consumed', $bill->units_consumed) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Amount (₹)</label>
            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $bill->amount) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['unpaid','paid'] as $s)
                <option value="{{ $s }}" {{ $bill->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="{{ route('bills.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
