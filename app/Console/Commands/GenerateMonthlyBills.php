<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Models\Connection;
use Illuminate\Console\Command;

class GenerateMonthlyBills extends Command
{
    protected $signature   = 'bills:generate {month?}';
    protected $description = 'Auto-generate bills for all active connections for a given month (default: current month)';

    // Rate per kW-hour in your currency
    const RATE_PER_KW = 8.50;

    // Assumed hours of usage per month per kW
    const HOURS_PER_MONTH = 200;

    public function handle()
    {
        $month = $this->argument('month') ?? now()->format('Y-m');

        $connections = Connection::with('farmer')->where('status', 'active')->get();

        if ($connections->isEmpty()) {
            $this->warn('No active connections found.');
            return;
        }

        $generated = 0;
        $skipped   = 0;

        foreach ($connections as $connection) {
            // Skip if bill already exists for this farmer + month
            $exists = Bill::where('farmer_id', $connection->farmer_id)
                          ->where('billing_month', $month)
                          ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $units  = round($connection->allocated_kw * self::HOURS_PER_MONTH, 2);
            $amount = round($units * self::RATE_PER_KW, 2);

            Bill::create([
                'farmer_id'      => $connection->farmer_id,
                'units_consumed' => $units,
                'amount'         => $amount,
                'billing_month'  => $month,
                'status'         => 'unpaid',
            ]);

            $generated++;
        }

        $this->info("Bills generated: {$generated} | Skipped (already exist): {$skipped}");
    }
}
