<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@geoasset.test'],
            [
                'name' => 'Admin Supervisor',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'tech@geoasset.test'],
            [
                'name' => 'Field Technician',
                'password' => Hash::make('password'),
                'role' => 'technician',
            ]
        );

        $samples = [
            [
                'asset_code' => 'AST-NL-001',
                'name' => 'Dataran Nilai Junction Light',
                'category' => 'Streetlight',
                'status' => 'Operational',
                'latitude' => 2.8185000,
                'longitude' => 101.7972000,
                'notes' => 'Main roundabout LED pole #14.',
            ],
            [
                'asset_code' => 'AST-NL-002',
                'name' => 'Bandar Baru Nilai Culvert Drain',
                'category' => 'Drainage',
                'status' => 'Needs Repair',
                'latitude' => 2.8212000,
                'longitude' => 101.7945000,
                'notes' => 'Silt buildup reported near storm grate.',
            ],
            [
                'asset_code' => 'AST-NL-003',
                'name' => 'Nilai Sentral Relay Mast',
                'category' => 'Telco Tower',
                'status' => 'Under Maintenance',
                'latitude' => 2.8154000,
                'longitude' => 101.8001000,
                'notes' => 'Scheduled backup battery swap.',
            ],
        ];

        foreach ($samples as $sample) {
            Asset::firstOrCreate(
                ['asset_code' => $sample['asset_code']],
                array_merge($sample, ['user_id' => $admin->id])
            );
        }
    }
}
