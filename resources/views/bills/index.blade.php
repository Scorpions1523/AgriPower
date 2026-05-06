@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5><i class="bi bi-receipt"></i> Bills</h5>
    <a href="{{ route('bills.create') }}" class="btn btn-danger btn-sm">+ Generate Bill</a>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('bills.index') }}" class="mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="unpaid" {{ ($filterStatus ?? '') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid"   {{ ($filterStatus ?? '') === 'paid'   ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1">Filter by Month</label>
            <input type="month" name="month" class="form-control form-control-sm" value="{{ $filterMonth ?? '' }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm w-100">Apply</button>
        </div>
        @if(!empty($filterStatus) || !empty($filterMonth))
        <div class="col-md-2">
            <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
        </div>
        @endif
    </div>
</form>

<p class="text-muted small">Showing {{ $bills->count() }} bill(s)</p>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>Farmer</th><th>Month</th><th>Units (kWh)</th><th>Amount (₹)</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($bills as $bill)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $bill->farmer->name ?? '—' }}</td>
            <td>{{ $bill->billing_month }}</td>
            <td>{{ $bill->units_consumed }}</td>
            <td>{{ number_format($bill->amount, 2) }}</td>
            <td>
                <span class="badge bg-{{ $bill->status === 'paid' ? 'success' : 'danger' }}">
                    {{ ucfirst($bill->status) }}
                </span>
            </td>
            <td class="d-flex gap-1 flex-wrap">
                <a href="{{ route('bills.edit', $bill) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('bills.pdf', $bill) }}" target="_blank" class="btn btn-sm btn-info">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <form action="{{ route('bills.destroy', $bill) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this bill?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">No bills found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
