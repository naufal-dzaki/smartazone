<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HealthMonitoringController extends Controller
{
    public function index()
    {
        return view('dashboard.pages.health-monitoring.index');
    }

    public function getData(Request $request)
    {
        $mountainId = Auth::user()->mountain_id;
        $search = $request->get('search', '');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);

        $allowedColumns = [
            'hl.timestamp', 'u.name', 'u.email', 'hl.heart_rate', 'hl.spo2', 'hl.stress_level'
        ];

        $orderColumn = $request->get('order_column', 'hl.timestamp');
        if (!in_array($orderColumn, $allowedColumns)) {
            $orderColumn = 'hl.timestamp';
        }

        $orderDir = $request->get('order_dir', 'desc');

        $subquery = DB::table('mountain_hiker_logs as hl')
            ->select(
                'hl.device_id',
                DB::raw('MAX(hl.timestamp) as latest_time')
            )
            ->groupBy('hl.device_id');

        $baseQuery = DB::table('mountain_bookings as mb')
            ->join('mountain_hiker_status as hs', 'mb.id', '=', 'hs.booking_id')
            ->join('mountain_devices as d', 'hs.device_id', '=', 'd.id')
            ->leftJoinSub($subquery, 'latest', function ($join) {
                $join->on('d.id', '=', 'latest.device_id');
            })
            ->leftJoin('mountain_hiker_logs as hl', function ($join) {
                $join->on('d.id', '=', 'hl.device_id')
                    ->on('hl.timestamp', '=', 'latest.latest_time');
            })
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->when($mountainId, fn($q) => $q->where('mb.mountain_id', $mountainId))
            ->where('mb.status', 'checked_in')
            ->where('hs.status', 'active')
            ->select(
                'mb.id as booking_id',
                'u.name as user_name',
                'u.email',
                'mb.checkin_time',
                'd.id as device_id',
                'd.battery_level',
                DB::raw('COALESCE(hl.heart_rate, 0) as heart_rate'),
                DB::raw('COALESCE(hl.spo2, 0) as spo2'),
                DB::raw('COALESCE(hl.stress_level, 0) as stress_level'),
                DB::raw('hl.timestamp as timestamp')
            );

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('u.name', 'like', "%{$search}%")
                    ->orWhere('u.email', 'like', "%{$search}%")
                    ->orWhere('d.id', 'like', "%{$search}%");
            });
        }

        $totalRecords = (clone $baseQuery)->distinct('mb.id')->count('mb.id');

        $logs = $baseQuery
            ->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $logs->map(function ($log) {
            $durationStr = '-';
            if ($log->checkin_time) {
                $checkin = Carbon::parse($log->checkin_time);
                $totalMinutes = (int) $checkin->diffInMinutes(now());

                $days = floor($totalMinutes / (24 * 60));
                $hours = floor(($totalMinutes % (24 * 60)) / 60);
                $minutes = $totalMinutes % 60;

                if ($days > 0) {
                    $durationStr = "{$days} Hari {$hours} Jam";
                } elseif ($hours > 0) {
                    $durationStr = "{$hours} Jam {$minutes} Mnt";
                } else {
                    $durationStr = "{$minutes} Mnt";
                }
            }

            $timestampStr = '-';
            $timeAgoStr = '';

            if ($log->timestamp) {
                $parsedTime = Carbon::parse($log->timestamp);
                $timestampStr = $parsedTime->format('d/m/Y H:i:s');

                $diffInMinutes = (int) $parsedTime->diffInMinutes(now());

                if ($diffInMinutes < 1) {
                    $timeAgoStr = 'Baru saja';
                } else {
                    $d = floor($diffInMinutes / (24 * 60));
                    $h = floor(($diffInMinutes % (24 * 60)) / 60);
                    $m = $diffInMinutes % 60;

                    $parts = [];
                    if ($d > 0) $parts[] = "{$d} hari";
                    if ($h > 0) $parts[] = "{$h} jam";
                    if ($m > 0) $parts[] = "{$m} menit";

                    $timeAgoStr = implode(' ', $parts) . ' lalu';
                }
            }

            return [
                'user_name' => $log->user_name,
                'email' => $log->email,
                'device_id' => $log->device_id,
                'battery_level' => $log->battery_level,
                'checkin_time' => $log->checkin_time ? Carbon::parse($log->checkin_time)->format('d M Y, H:i') : '-',
                'duration' => $durationStr,
                'heart_rate' => $log->heart_rate > 0 ? "{$log->heart_rate} bpm" : '-',
                'spo2' => $log->spo2 > 0 ? "{$log->spo2}%" : '-',
                'stress_level' => $log->stress_level > 0 ? $log->stress_level : '-',
                'timestamp' => $timestampStr,
                'time_ago' => $timeAgoStr,
                'health_status' => $this->getHealthStatus($log->heart_rate, $log->spo2, $log->stress_level),
                'booking_id' => $log->booking_id
            ];
        });

        return response()->json([
            'draw' => intval($request->get('draw', 1)),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    public function getHealthStats()
    {
        $mountainId = Auth::user()->mountain_id;

        $subquery = DB::table('mountain_hiker_logs as hl')
            ->select(
                'hl.device_id',
                DB::raw('MAX(hl.timestamp) as latest_time')
            )
            ->groupBy('hl.device_id');

        $baseBookings = DB::table('mountain_bookings as mb')
            ->join('mountain_hiker_status as hs', 'mb.id', '=', 'hs.booking_id')
            ->join('mountain_devices as d', 'hs.device_id', '=', 'd.id')
            ->leftJoinSub($subquery, 'latest', function ($join) {
                $join->on('d.id', '=', 'latest.device_id');
            })
            ->leftJoin('mountain_hiker_logs as hl', function ($join) {
                $join->on('d.id', '=', 'hl.device_id')
                    ->on('hl.timestamp', '=', 'latest.latest_time');
            })
            ->when($mountainId, fn($q) => $q->where('mb.mountain_id', $mountainId))
            ->where('mb.status', 'checked_in')
            ->where('hs.status', 'active');

        $totalActiveHikers = (clone $baseBookings)
            ->distinct('mb.id')
            ->count('mb.id');

        $criticalHikers = (clone $baseBookings)
            ->where(function ($q) {
                $q->where('hl.heart_rate', '>', 120)
                    ->orWhere('hl.heart_rate', '<', 50)
                    ->orWhere('hl.spo2', '<', 90)
                    ->orWhere('hl.stress_level', '>', 7);
            })
            ->distinct('mb.id')
            ->count('mb.id');

        $recentAlerts = (clone $baseBookings)
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select(
                'u.name as user_name',
                'm.name as mountain_name',
                'hl.heart_rate',
                'hl.spo2',
                'hl.stress_level',
                'hl.timestamp'
            )
            ->where(function ($q) {
                $q->where('hl.heart_rate', '>', 120)
                    ->orWhere('hl.heart_rate', '<', 50)
                    ->orWhere('hl.spo2', '<', 90)
                    ->orWhere('hl.stress_level', '>', 7);
            })
            ->where('hl.timestamp', '>=', now()->subHour())
            ->orderByDesc('hl.timestamp')
            ->limit(10)
            ->get();

        return response()->json([
            'total_active' => $totalActiveHikers,
            'critical_hikers' => $criticalHikers,
            'recent_alerts' => $recentAlerts->count(),
            'alert_details' => $recentAlerts
        ]);
    }

    public function getHikerHealth($bookingId)
    {
        $healthData = DB::table('mountain_hiker_logs as hl')
            ->join('mountain_hiker_status as hs', 'hl.hiker_status_id', '=', 'hs.id')
            ->join('mountain_bookings as mb', 'hs.booking_id', '=', 'mb.id')
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select(
                'u.name as user_name',
                'u.email',
                'm.name as mountain_name',
                'hl.heart_rate',
                'hl.spo2',
                'hl.stress_level',
                'hl.timestamp',
                'hl.latitude',
                'hl.longitude'
            )
            ->where('hs.booking_id', $bookingId)
            ->orderBy('hl.timestamp', 'desc')
            ->limit(48)
            ->get();

        if ($healthData->isEmpty()) {
            return response()->json(['error' => 'Tidak ada data kesehatan'], 404);
        }

        $avgHeartRate = $healthData->avg('heart_rate');
        $avgSpo2 = $healthData->avg('spo2');
        $avgStress = $healthData->avg('stress_level');
        $latest = $healthData->first();

        return response()->json([
            'hiker_info' => [
                'name' => $latest->user_name,
                'email' => $latest->email,
                'mountain' => $latest->mountain_name
            ],
            'current_status' => $this->getHealthStatus($latest->heart_rate, $latest->spo2, $latest->stress_level),
            'latest_reading' => [
                'heart_rate' => $latest->heart_rate,
                'spo2' => $latest->spo2,
                'body_temperature' => $latest->stress_level,
                'timestamp' => $latest->timestamp,
                'latitude' => $latest->latitude,
                'longitude' => $latest->longitude
            ],
            'averages' => [
                'heart_rate' => round($avgHeartRate, 1),
                'spo2' => round($avgSpo2, 1),
                'body_temperature' => round($avgStress, 1)
            ],
            'readings' => $healthData->map(function($item) {
                return [
                    'timestamp' => $item->timestamp,
                    'heart_rate' => $item->heart_rate,
                    'body_temperature' => $item->stress_level,
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude
                ];
            })
        ]);
    }

    public function getChartData($bookingId)
    {
        $data = DB::table('mountain_hiker_logs as hl')
            ->join('mountain_hiker_status as hs', 'hl.hiker_status_id', '=', 'hs.id')
            ->select('hl.heart_rate', 'hl.spo2', 'hl.stress_level as body_temperature', 'hl.timestamp')
            ->where('hs.booking_id', $bookingId)
            ->orderBy('hl.timestamp', 'desc')
            ->limit(48)
            ->get()
            ->reverse()
            ->values();

        return response()->json($data);
    }

    private function getHealthStatus($heartRate, $spo2, $bodyTemp)
    {
        if ($heartRate > 120 || $heartRate < 50 || $spo2 < 90 || $bodyTemp > 38.5 || $bodyTemp < 35.0) {
            return 'critical';
        }

        if ($heartRate > 100 || $heartRate < 60 || $spo2 < 94 || $bodyTemp > 37.8 || $bodyTemp < 35.5) {
            return 'warning';
        }

        return 'normal';
    }

    public function sendHealthAlert(Request $request)
    {
        DB::table('mountain_sos_signals')->insert([
            'booking_id' => $request->booking_id,
            'mountain_id' => Auth::user()->mountain_id,
            'timestamp' => now(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'message' => $request->message ?? 'Peringatan kesehatan otomatis: kondisi vital tidak normal'
        ]);

        return response()->json(['success' => 'Peringatan kesehatan berhasil dikirim']);
    }
}
