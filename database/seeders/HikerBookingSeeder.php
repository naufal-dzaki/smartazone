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

        $bookings[] = $this->generateBookingData($leadIds[0], $mountainId, 'active', ['Naufal', 'Bagas', 'Rozi', 'There', 'Aisyah']);

        $bookings[] = $this->generateBookingData($leadIds[1], $mountainId, 'active', ['Bilal', 'Angga', 'Zaki', 'Greedy']);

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

                $startTime = $now->copy()->subHours(2);

                $statusId = DB::table('mountain_hiker_status')->insertGetId([
                    'booking_id' => $bookingId,
                    'mountain_id' => $mountainId,
                    'device_id' => $deviceId,
                    'hiker_name' => $leads[$index]['name'],
                    'status' => 'active',
                    'started_at' => $startTime,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $currentLat = -8.411000;
                $currentLon = 116.457000;

                $logCount = rand(20, 40);

                $logsToInsert = [];
                $logTime = $startTime->copy();

                for ($j = 0; $j < $logCount; $j++) {
                    $latShift = rand(-2, 5) / 10000;
                    $lonShift = rand(-2, 5) / 10000;

                    $currentLat += $latShift;
                    $currentLon += $lonShift;

                    $logTime->addMinutes(rand(2, 5));

                    $bodyTemp = 36 + (rand(0, 20) / 10);

                    $logsToInsert[] = [
                        'device_id' => $deviceId,
                        'hiker_status_id' => $statusId,
                        'heart_rate' => rand(85, 115),
                        'spo2' => rand(95, 99),
                        'stress_level' => $bodyTemp,
                        'latitude' => $currentLat,
                        'longitude' => $currentLon,
                        'timestamp' => $logTime->format('Y-m-d H:i:s'),
                        'created_at' => $logTime->format('Y-m-d H:i:s'),
                        'updated_at' => $logTime->format('Y-m-d H:i:s'),
                    ];
                }

                DB::table('mountain_hiker_logs')->insert($logsToInsert);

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
            'hike_date' => $isCheckedIn ? $now->toDateString() : $now->copy()->addDays(1)->toDateString(),
            'return_date' => $isCheckedIn ? $now->copy()->addDays(2)->toDateString() : $now->copy()->addDays(3)->toDateString(),
            'team_size' => count($members) + 1,
            'members' => json_encode($membersJson),
            'status' => $status,
            'qr_code' => Str::random(10),
            'checkin_time' => $isCheckedIn ? $now->copy()->subHours(2) : null,
            'checkout_time' => $isCompleted ? $now->copy()->subHours(1) : null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
}
