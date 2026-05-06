<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Connection;
use App\Models\Farmer;
use App\Models\PowerZone;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_zones'        => PowerZone::count(),
            'total_farmers'      => Farmer::count(),
            'active_connections' => Connection::where('status', 'active')->count(),
            'unpaid_bills'       => Bill::where('status', 'unpaid')->count(),
        ];

        // Monthly usage chart — last 6 months dynamically
        $chartMonths   = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $chartMonths[]   = now()->subMonths($i)->format('Y-m');
            $monthlyLabels[] = now()->subMonths($i)->format('M Y');
        }
        $monthlyUnits = array_map(
            fn($m) => (float) Bill::where('billing_month', $m)->get()->sum('units_consumed'),
            $chartMonths
        );

        // Zone-wise load chart
        $zones         = PowerZone::all();
        $zoneLabels    = $zones->pluck('name')->toArray();
        $zoneAllocated = [];
        $zoneCapacity  = [];
        $zoneAlerts    = [];

        foreach ($zones as $zone) {
            // Use collection sum — MongoDB driver doesn't support SQL-style sum() reliably
            $allocated = (float) Connection::where('power_zone_id', (string)$zone->_id)
                                           ->where('status', 'active')
                                           ->get()
                                           ->sum('allocated_kw');
            $zoneAllocated[] = $allocated;
            $zoneCapacity[]  = (float) $zone->capacity_kw;

            if ($zone->capacity_kw > 0 && ($allocated / $zone->capacity_kw) >= 0.9) {
                $zoneAlerts[] = $zone->name . ' (' . round(($allocated / $zone->capacity_kw) * 100) . '% used)';
            }
        }

        // Unpaid bill warnings — farmers with unpaid bills
        $unpaidWarnings = Bill::with('farmer')
            ->where('status', 'unpaid')
            ->get()
            ->map(fn($b) => ($b->farmer->name ?? 'Unknown') . ' — ' . $b->billing_month . ' (₹' . number_format($b->amount, 2) . ')')
            ->take(5)
            ->toArray();

        return view('dashboard', compact(
            'data', 'monthlyLabels', 'monthlyUnits',
            'zoneLabels', 'zoneAllocated', 'zoneCapacity',
            'zoneAlerts', 'unpaidWarnings'
        ));
    }

    public function generateBills()
    {
        Artisan::call('bills:generate');
        $output = trim(Artisan::output());
        return redirect()->route('dashboard')->with('success', $output ?: 'Bills generated successfully.');
    }
}
