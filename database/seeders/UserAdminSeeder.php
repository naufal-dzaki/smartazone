<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserAdminSeeder extends Seeder
{
    public function run(): void
    {
        $mountainId = DB::table('mountains')->where('subdomains', 'rinjani')->value('id');

        DB::table('users')->insert([
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@smartazone.com',
                'password' => Hash::make('password'),
                'user_type' => 'superadmin',
                'mountain_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Admin Rinjani',
                'email' => 'admin.rinjani@smartazone.com',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'mountain_id' => $mountainId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
