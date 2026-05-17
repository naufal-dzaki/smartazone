<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MountainDeviceSeeder extends Seeder
{
    public function run(): void
    {
        $mountainId = DB::table('mountains')->where('subdomains', 'rinjani')->value('id');
        $devices = [];

        for ($i = 1; $i <= 5; $i++) {
            $devices[] = [
                'mountain_id' => $mountainId,
                'battery_level' => 100,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('mountain_devices')->insert($devices);
    }
}