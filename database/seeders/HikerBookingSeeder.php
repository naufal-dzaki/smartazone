<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;

class HikerBookingSeeder extends Seeder
{
    public function run(): void
    {
        $mountainId = DB::table('mountains')->where('subdomains', 'rinjani')->value('id');
        $devices = DB::table('mountain_devices')->where('mountain_id', $mountainId)->pluck('id')->toArray();
        $now = Carbon::now();

        $leads = [
            ['name' => 'Reno', 'email' => 'reno@gmail.com'],
            ['name' => 'Aswin', 'email' => 'aswin@gmail.com'],
        ];

        for ($i = 3; $i <= 10; $i++) {
            $leads[] = [
                'name' => 'Pendaki Lead ' . $i,
                'email' => 'pendakilead' . $i . '@gmail.com'
            ];
        }

        $leadIds = [];
        foreach ($leads as $lead) {
            $leadIds[] = DB::table('users')->insertGetId([
                'name' => $lead['name'],
                'email' => $lead['email'],
                'password' => Hash::make('password'),
                'user_type' => 'pendaki',
                'mountain_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $bookings = [];

        // Tim Reno (Belum Check-in / active)
        $bookings[] = $this->generateBookingData($leadIds[0], $mountainId, 'active', ['Naufal', 'Bagas', 'Rozi', 'There', 'Aisyah']);

        // Tim Aswin (Belum Check-in / active)
        $bookings[] = $this->generateBookingData($leadIds[1], $mountainId, 'active', ['Bilal', 'Angga', 'Zaki', 'Greedy']);

        // Sisa 8 Tim Random (3 checked_in, 3 completed, 2 active)
        $statuses = ['checked_in', 'checked_in', 'checked_in', 'completed', 'completed', 'completed', 'active', 'active'];

        for ($i = 2; $i < 10; $i++) {
            $members = ['Member A', 'Member B', 'Member C'];
            $bookings[] = $this->generateBookingData($leadIds[$i], $mountainId, $statuses[$i - 2], $members);
        }

        $deviceIndex = 0;

        foreach ($bookings as $index => $bData) {
            $bookingId = DB::table('mountain_bookings')->insertGetId($bData);
            $status = $bData['status'];

            if ($status === 'checked_in' && $deviceIndex < 3) {
                $deviceId = $devices[$deviceIndex];

                $statusId = DB::table('mountain_hiker_status')->insertGetId([
                    'booking_id' => $bookingId,
                    'mountain_id' => $mountainId,
                    'device_id' => $deviceId,
                    'hiker_name' => $leads[$index]['name'],
                    'status' => 'active',
                    'started_at' => $now->copy()->subHours(2),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('mountain_hiker_logs')->insert([
                    'device_id' => $deviceId,
                    'hiker_status_id' => $statusId,
                    'heart_rate' => rand(85, 110),
                    'spo2' => rand(95, 99),
                    'stress_level' => rand(20, 50),
                    'latitude' => -8.411,
                    'longitude' => 116.457,
                    'timestamp' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $deviceIndex++;
            }
        }
    }

    /**
     * Helper untuk mempermudah generate array booking
     */
    private function generateBookingData($userId, $mountainId, $status, $members)
    {
        $now = Carbon::now();
        $isCompleted = ($status === 'completed');
        $isCheckedIn = ($status === 'checked_in' || $isCompleted);

        $membersJson = array_map(function($m) { return ['name' => $m]; }, $members);

        return [
            'user_id' => $userId,
            'mountain_id' => $mountainId,
            'hike_date' => $now->copy()->addDays(1)->toDateString(),
            'return_date' => $now->copy()->addDays(3)->toDateString(),
            'team_size' => count($members) + 1,
            'members' => json_encode($membersJson),
            'status' => $status,
            'qr_code' => Str::random(10),
            'checkin_time' => $isCheckedIn ? $now->copy()->subDays(2) : null,
            'checkout_time' => $isCompleted ? $now->copy()->subHours(1) : null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
}
