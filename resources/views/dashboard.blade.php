@extends('layouts.app')

@section('content')
<h4 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard — Electric Power Distribution for Agriculture</h4>

{{-- Alerts --}}
@if(count($zoneAlerts) > 0)
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
        <div>
            <strong>Zone Capacity Warning!</strong>
            <ul class="mb-0 mt-1">
                @foreach($zoneAlerts as $alert)
                    <li>{{ $alert }} is near or over capacity</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(count($unpaidWarnings) > 0)
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="bi bi-cash-coin fs-5 mt-1"></i>
        <div>
            <strong>Unpaid Bill Reminders</strong>
            <ul class="mb-0 mt-1">
                @foreach($unpaidWarnings as $w)
                    <li>{{ $w }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Stat Cards --}}
<div class="row g-4">
    <div class="col-md-3">
        <div class="card stat-card border-primary p-3">
            <div class="text-muted small">Power Zones</div>
            <div class="fs-2 fw-bold text-primary">{{ $data['total_zones'] }}</div>
            <i class="bi bi-grid-3x3-gap fs-4 text-primary"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-success p-3">
            <div class="text-muted small">Registered Farmers</div>
            <div class="fs-2 fw-bold text-success">{{ $data['total_farmers'] }}</div>
            <i class="bi bi-people fs-4 text-success"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-warning p-3">
            <div class="text-muted small">Active Connections</div>
            <div class="fs-2 fw-bold text-warning">{{ $data['active_connections'] }}</div>
            <i class="bi bi-plug fs-4 text-warning"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-danger p-3">
            <div class="text-muted small">Unpaid Bills</div>
            <div class="fs-2 fw-bold text-danger">{{ $data['unpaid_bills'] }}</div>
            <i class="bi bi-receipt fs-4 text-danger"></i>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row mt-4 g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <h6 class="mb-3"><i class="bi bi-bar-chart-line"></i> Monthly Electricity Usage (kWh)</h6>
            <canvas id="monthlyChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="mb-3"><i class="bi bi-pie-chart"></i> Zone-wise Load vs Capacity (kW)</h6>
            <canvas id="zoneChart" height="120"></canvas>
        </div>
    </div>
</div>

{{-- Quick Links + Auto Bill --}}
<div class="row mt-4 g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h6>Quick Links</h6>
            <a href="{{ route('power.create') }}" class="btn btn-outline-primary mb-2 w-100">+ Add Power Zone</a>
            <a href="{{ route('farmers.create') }}" class="btn btn-outline-success mb-2 w-100">+ Register Farmer</a>
            <a href="{{ route('connections.create') }}" class="btn btn-outline-warning mb-2 w-100">+ New Connection</a>
            <a href="{{ route('bills.create') }}" class="btn btn-outline-danger w-100">+ Manual Bill</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h6><i class="bi bi-lightning-charge"></i> Auto Bill Generation</h6>
            <p class="text-muted small mb-3">
                Generates bills for <strong>all active connections</strong> based on allocated kW.
                Runs on the <strong>1st of every month</strong>, or trigger manually.
            </p>
            <p class="text-muted small mb-3">
                <i class="bi bi-info-circle"></i>
                Rate: <strong>₹8.50 / unit</strong> &nbsp;|&nbsp; Usage: <strong>200 hrs/month</strong>
                &nbsp;|&nbsp; Formula: <code>allocated_kw × 200 × 8.50</code>
            </p>
            <form method="POST" action="{{ route('bills.generate') }}">
                @csrf
                <button type="submit" class="btn btn-warning w-100">
                    <i class="bi bi-receipt"></i> Generate Bills for {{ now()->format('F Y') }}
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const isDark = () => document.documentElement.getAttribute('data-bs-theme') === 'dark';
const gridColor  = () => isDark() ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.08)';
const labelColor = () => isDark() ? '#ccc' : '#555';

// Monthly Usage Chart
const mCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(mCtx, {
    type: 'bar',
    data: {
        labels: @json($monthlyLabels),
        datasets: [{
            label: 'Units (kWh)',
            data: @json($monthlyUnits),
            backgroundColor: 'rgba(79,195,247,0.6)',
            borderColor: '#4fc3f7',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: labelColor() } } },
        scales: {
            x: { ticks: { color: labelColor() }, grid: { color: gridColor() } },
            y: { ticks: { color: labelColor() }, grid: { color: gridColor() } }
        }
    }
});

// Zone Load Chart
const zCtx = document.getElementById('zoneChart').getContext('2d');
const zoneChart = new Chart(zCtx, {
    type: 'bar',
    data: {
        labels: @json($zoneLabels),
        datasets: [
            {
                label: 'Allocated (kW)',
                data: @json($zoneAllocated),
                backgroundColor: 'rgba(255,183,77,0.7)',
                borderColor: '#ffb74d',
                borderWidth: 2,
                borderRadius: 6,
            },
            {
                label: 'Capacity (kW)',
                data: @json($zoneCapacity),
                backgroundColor: 'rgba(129,199,132,0.4)',
                borderColor: '#81c784',
                borderWidth: 2,
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: labelColor() } } },
        scales: {
            x: { ticks: { color: labelColor() }, grid: { color: gridColor() } },
            y: { ticks: { color: labelColor() }, grid: { color: gridColor() } }
        }
    }
});

// Re-render charts on theme toggle
document.getElementById('themeToggle').addEventListener('click', () => {
    setTimeout(() => {
        [monthlyChart, zoneChart].forEach(c => {
            c.options.plugins.legend.labels.color = labelColor();
            c.options.scales.x.ticks.color = labelColor();
            c.options.scales.y.ticks.color = labelColor();
            c.options.scales.x.grid.color  = gridColor();
            c.options.scales.y.grid.color  = gridColor();
            c.update();
        });
    }, 50);
});
</script>
@endsection
