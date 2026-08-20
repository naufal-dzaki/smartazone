<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HikerHistoryController extends Controller
{
    public function index()
    {
        return view('dashboard.pages.hiker-history.index');
    }

    public function getData(Request $request)
    {
        $mountainId = Auth::user()->mountain_id;
        $search = $request->get('search', '');
        $statusFilter = $request->get('status', '');
        $start  = $request->get('start', 0);
        $length = $request->get('length', 10);
        $orderColumn = $request->get('order_column', 'mb.hike_date');
        $orderDir    = $request->get('order_dir', 'desc');

        $feedbackAvg = DB::table('mountain_feedbacks')
            ->select('booking_id', DB::raw('ROUND(AVG(rating), 1) AS avg_rating'))
            ->groupBy('booking_id');

        $query = DB::table('mountain_bookings as mb')
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->leftJoinSub($feedbackAvg, 'f', function ($join) {
                $join->on('mb.id', '=', 'f.booking_id');
            })
            ->select(
                'u.id as user_id',
                'u.name as user_name',
                'u.email',
                'u.phone',
                'mb.id as booking_id',
                'mb.status',
                'mb.team_size',
                'mb.hike_date as start_time',
                'mb.return_date as end_time',
                'mb.total_duration_minutes',
                'mb.checkin_time',
                'mb.checkout_time',
                DB::raw('COALESCE(f.avg_rating, 0) AS avg_rating')
            )
            ->when($mountainId, fn($q) => $q->where('mb.mountain_id', $mountainId))
            ->where('u.user_type', 'pendaki');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('u.name', 'LIKE', "%{$search}%")
                  ->orWhere('u.email', 'LIKE', "%{$search}%")
                  ->orWhere('u.phone', 'LIKE', "%{$search}%")
                  ->orWhere('mb.id', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($statusFilter)) {
            $query->where('mb.status', $statusFilter);
        }

        $totalRecords = $query->count();

        $histories = $query->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $histories->map(function ($history) {
            $durationText = '-';
            $minutes = 0;

            if ($history->total_duration_minutes) {
                $minutes = $history->total_duration_minutes;
            } elseif ($history->checkin_time) {
                $minutes = Carbon::parse($history->checkin_time)->diffInMinutes(now());
            }

            if ($minutes > 0) {
                $d = floor($minutes / (24 * 60));
                $h = floor(($minutes % (24 * 60)) / 60);
                $m = $minutes % 60;

                $parts = [];
                if ($d > 0) $parts[] = "{$d}h";
                if ($h > 0) $parts[] = "{$h}j";
                if ($m > 0) $parts[] = "{$m}m";
                $durationText = implode(' ', $parts);
            }

            return [
                'user_name'        => $history->user_name,
                'email'            => $history->email,
                'phone'            => $history->phone,
                'team_size'        => $history->team_size ?? 1,
                'start_time'       => $history->start_time ? date('d/m/Y', strtotime($history->start_time)) : '-',
                'end_time'         => $history->end_time ? date('d/m/Y', strtotime($history->end_time)) : '-',
                'total_duration'   => $durationText,
                'avg_rating'       => $history->avg_rating,
                'status'           => $history->status,
                'booking_id'       => $history->booking_id
            ];
        });

        return response()->json([
            'draw'            => intval($request->get('draw', 1)),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }

    public function show($bookingId)
    {
        $history = DB::table('mountain_bookings as mb')
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select(
                'u.name as leader_name',
                'u.email as leader_email',
                'u.phone as leader_phone',
                'u.nik as leader_nik',
                'u.emergency_contact as leader_emergency',
                'm.name as mountain_name',
                'mb.*'
            )
            ->where('mb.id', $bookingId)
            ->first();

        if (!$history) {
            return response()->json(['error' => 'Data pendakian tidak ditemukan'], 404);
        }

        $teamMembers = [];
        $teamMembers[] = [
            'name' => $history->leader_name,
            'nik' => $history->leader_nik ?? '-',
            'phone' => $history->leader_phone ?? '-',
            'emergency_contact' => $history->leader_emergency ?? '-',
            'role' => 'Ketua'
        ];

        $membersJson = json_decode($history->members, true);
        if (is_array($membersJson)) {
            foreach ($membersJson as $m) {
                $teamMembers[] = [
                    'name' => $m['name'] ?? '-',
                    'nik' => $m['nik'] ?? '-',
                    'phone' => $m['phone'] ?? '-',
                    'emergency_contact' => $m['emergency_contact'] ?? '-',
                    'role' => 'Anggota'
                ];
            }
        }

        $equipmentRentals = DB::table('mountain_equipment_rentals as mer')
            ->join('mountain_equipments as me', 'mer.equipment_id', '=', 'me.id')
            ->select('me.name', 'mer.quantity', 'mer.status')
            ->where('mer.booking_id', $bookingId)
            ->get();

        $feedback = DB::table('mountain_feedbacks')
            ->where('booking_id', $bookingId)
            ->select('rating', 'comment', 'image_url', 'created_at')
            ->first();

        $hasTracking = DB::table('mountain_hiker_logs as hl')
            ->join('mountain_hiker_status as hs', 'hl.hiker_status_id', '=', 'hs.id')
            ->where('hs.booking_id', $bookingId)
            ->exists();

        return response()->json([
            'history'          => $history,
            'team_members'     => $teamMembers,
            'equipment_rentals'=> $equipmentRentals,
            'feedback'         => $feedback,
            'has_tracking'     => $hasTracking
        ]);
    }

    public function getTrackingRoute($bookingId)
    {
        $logs = DB::table('mountain_hiker_logs as hl')
            ->join('mountain_hiker_status as hs', 'hl.hiker_status_id', '=', 'hs.id')
            ->where('hs.booking_id', $bookingId)
            ->orderBy('hl.timestamp', 'asc')
            ->select('hl.latitude', 'hl.longitude', 'hl.timestamp')
            ->get();

        return response()->json([
            'route' => $logs->map(fn($log) => [
                'lat' => floatval($log->latitude),
                'lng' => floatval($log->longitude),
                'timestamp' => Carbon::parse($log->timestamp)->format('d M Y H:i:s') // Dipercantik
            ])
        ]);
    }
}
