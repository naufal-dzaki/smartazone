<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MountainSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mountains')->insert([
            'name' => 'Gunung Rinjani',
            'subdomains' => 'rinjani',
            'location' => 'Lombok, Nusa Tenggara Barat',
            'description' => 'Gunung Rinjani adalah gunung yang berlokasi di Pulau Lombok, Nusa Tenggara Barat.',
            'status' => 'active',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}