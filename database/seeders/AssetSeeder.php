<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\MaintenanceLog;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            [
                'code' => 'AC-001',
                'name' => 'AC Sharp 1PK - R. Guru',
                'category' => 'Elektronik',
                'location' => 'Ruang Guru',
                'status' => 'maintenance',
                'purchase_date' => '2023-01-10',
            ],
            [
                'code' => 'LAP-042',
                'name' => 'MacBook Air M2 - Kepsek',
                'category' => 'IT Device',
                'location' => 'Ruang Kepsek',
                'status' => 'good',
                'purchase_date' => '2023-05-20',
            ],
            [
                'code' => 'PRN-012',
                'name' => 'Epson L3210 - Tata Usaha',
                'category' => 'Office',
                'location' => 'Ruang TU',
                'status' => 'good',
                'purchase_date' => '2022-11-15',
            ],
            [
                'code' => 'BLD-005',
                'name' => 'Gedung Lab Komputer',
                'category' => 'Bangunan',
                'location' => 'Lt. 2',
                'status' => 'broken',
                'purchase_date' => '2020-01-01',
            ],
        ];

        foreach ($assets as $assetData) {
            $asset = Asset::create($assetData);
            
            // Create some logs
            MaintenanceLog::create([
                'asset_id' => $asset->id,
                'technician_name' => 'Budi Santoso',
                'maintenance_date' => now()->subDays(rand(1, 30)),
                'type' => 'Routine',
                'description' => 'Pengecekan berkala dan pembersihan.',
                'cost' => rand(100000, 500000),
            ]);
        }
    }
}
