<?php

namespace Database\Seeders;

use App\Models\Connection;
use App\Models\Farmer;
use App\Models\PowerZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default admin user
        User::firstOrCreate(['email' => 'admin@agripower.com'], [
            'name'     => 'Admin',
            'password' => Hash::make('password'),
        ]);

        // 5 Power Zones
        $zones = [
            ['name' => 'Zone Alpha',   'location' => 'North District',  'capacity_kw' => 500.00, 'status' => 'active'],
            ['name' => 'Zone Beta',    'location' => 'South District',  'capacity_kw' => 350.00, 'status' => 'active'],
            ['name' => 'Zone Gamma',   'location' => 'East District',   'capacity_kw' => 420.00, 'status' => 'active'],
            ['name' => 'Zone Delta',   'location' => 'West District',   'capacity_kw' => 280.00, 'status' => 'active'],
            ['name' => 'Zone Epsilon', 'location' => 'Central District','capacity_kw' => 600.00, 'status' => 'active'],
        ];

        foreach ($zones as $zone) {
            PowerZone::firstOrCreate(['name' => $zone['name']], $zone);
        }

        $zoneIds = PowerZone::pluck('id', 'name');

        // 5 Farmers
        $farmers = [
            ['name' => 'Ravi Kumar',   'phone' => '9876543210', 'address' => '12 Green Fields, North District',  'power_zone_id' => $zoneIds['Zone Alpha']],
            ['name' => 'Suresh Patel', 'phone' => '9876543211', 'address' => '45 Wheat Lane, South District',   'power_zone_id' => $zoneIds['Zone Beta']],
            ['name' => 'Meena Devi',   'phone' => '9876543212', 'address' => '7 Harvest Road, East District',   'power_zone_id' => $zoneIds['Zone Gamma']],
            ['name' => 'Arjun Singh',  'phone' => '9876543213', 'address' => '88 Crop Circle, West District',   'power_zone_id' => $zoneIds['Zone Delta']],
            ['name' => 'Lakshmi Bai',  'phone' => '9876543214', 'address' => '3 Paddy Street, Central District','power_zone_id' => $zoneIds['Zone Epsilon']],
        ];

        foreach ($farmers as $farmer) {
            Farmer::firstOrCreate(['phone' => $farmer['phone']], $farmer);
        }

        $farmerIds = Farmer::pluck('id', 'name');

        // Sample bills — Dec 2024 to Apr 2025 for each farmer
        $billData = [
            'Ravi Kumar'   => ['units' => [1050, 980, 1100, 870, 920],  'rate' => 8.50],
            'Suresh Patel' => ['units' => [720,  690, 760,  640, 700],  'rate' => 8.50],
            'Meena Devi'   => ['units' => [830,  800, 870,  750, 810],  'rate' => 8.50],
            'Arjun Singh'  => ['units' => [510,  480, 530,  460, 500],  'rate' => 8.50],
            'Lakshmi Bai'  => ['units' => [1200, 1150, 1250, 1050, 1100], 'rate' => 8.50],
        ];
        $months = ['2024-12', '2025-01', '2025-02', '2025-03', '2025-04'];

        foreach ($billData as $farmerName => $info) {
            $farmerId = $farmerIds[$farmerName] ?? null;
            if (!$farmerId) continue;
            foreach ($months as $i => $month) {
                \App\Models\Bill::firstOrCreate(
                    ['farmer_id' => $farmerId, 'billing_month' => $month],
                    [
                        'units_consumed' => $info['units'][$i],
                        'amount'         => round($info['units'][$i] * $info['rate'], 2),
                        'status'         => $i < 3 ? 'paid' : 'unpaid',
                    ]
                );
            }
        }

        // 5 Connections
        $connections = [
            ['farmer_id' => $farmerIds['Ravi Kumar'],   'power_zone_id' => $zoneIds['Zone Alpha'],   'allocated_kw' => 5.00,  'status' => 'active',       'connected_date' => '2024-01-15'],
            ['farmer_id' => $farmerIds['Suresh Patel'], 'power_zone_id' => $zoneIds['Zone Beta'],    'allocated_kw' => 3.50,  'status' => 'active',       'connected_date' => '2024-02-10'],
            ['farmer_id' => $farmerIds['Meena Devi'],   'power_zone_id' => $zoneIds['Zone Gamma'],   'allocated_kw' => 4.00,  'status' => 'active',       'connected_date' => '2024-03-05'],
            ['farmer_id' => $farmerIds['Arjun Singh'],  'power_zone_id' => $zoneIds['Zone Delta'],   'allocated_kw' => 2.50,  'status' => 'disconnected', 'connected_date' => '2024-04-20'],
            ['farmer_id' => $farmerIds['Lakshmi Bai'],  'power_zone_id' => $zoneIds['Zone Epsilon'], 'allocated_kw' => 6.00,  'status' => 'active',       'connected_date' => '2024-05-01'],
        ];

        foreach ($connections as $connection) {
            Connection::firstOrCreate(
                ['farmer_id' => $connection['farmer_id'], 'power_zone_id' => $connection['power_zone_id']],
                $connection
            );
        }
    }
}
