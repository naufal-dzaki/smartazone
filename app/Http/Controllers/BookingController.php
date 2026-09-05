<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    private function getMountainPricing($mountainId = 1)
    {
        return [
            'ticket_price' => 25000
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $pricing = $this->getMountainPricing(1);

        return view('booking', compact('user', 'pricing'));
    }

    public function landingPage()
    {
        $pricing = $this->getMountainPricing(1);

        return view('landing-page', compact('pricing'));
    }

    public function booking(){
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk untuk melakukan booking.');
        }

        request()->validate([
            'mountain_id' => ['required', 'integer'],
            'hike_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:hike_date'],
            'team_size' => ['required', 'integer', 'min:1'],
            'members' => ['nullable', 'string'],
            'leader_name' => ['required', 'string'],
            'leader_phone' => ['required', 'string'],
            'leader_nik' => ['required', 'string'],
            'leader_emergency' => ['required', 'string'],
        ]);

        $user = Auth::user();

        DB::table('users')->where('id', $user->id)->update([
            'name' => request('leader_name'),
            'phone' => request('leader_phone'),
            'nik' => request('leader_nik'),
            'emergency_contact' => request('leader_emergency'),
            'updated_at' => now()
        ]);

        $mountainId = (int) request('mountain_id', 1);
        $hike_date = Carbon::parse(request('hike_date'));
        $return_date = Carbon::parse(request('return_date'));
        $teamSize = (int) request('team_size');

        $members = json_decode(request('members', '[]'), true);

        $totalDurationMinutes = $return_date->diffInMinutes($hike_date);

        $mountainName = DB::table('mountains')->where('id', $mountainId)->value('name') ?? 'MNT';
        $prefix = strtoupper(substr(str_replace(' ', '', $mountainName), 0, 3)); // Ambil 3 huruf pertama

        $dateStr = now()->format('ymd');

        $randomStr = strtoupper(\Illuminate\Support\Str::random(4));

        $trackingCode = "{$prefix}-{$dateStr}-{$randomStr}";

        $bookingId = DB::table('mountain_bookings')->insertGetId([
            'user_id' => $user->id,
            'mountain_id' => $mountainId,
            'hike_date' => $hike_date->toDateString(),
            'return_date' => $return_date->toDateString(),
            'team_size' => $teamSize,
            'members' => json_encode($members),
            'status' => 'pending',
            'qr_code' => $trackingCode,
            'checkin_time' => null,
            'checkout_time' => null,
            'total_duration_minutes' => $totalDurationMinutes,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('booking.payment', $bookingId)->with('success', 'Booking berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function payment($id)
    {
        $booking = DB::table('mountain_bookings as mb')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select('mb.*', 'm.name as mountain_name')
            ->where('mb.id', $id)
            ->where('mb.user_id', Auth::id())
            ->first();

        if (!$booking || $booking->status !== 'pending') {
            return redirect()->route('booking-history');
        }

        $hike_date = Carbon::parse($booking->hike_date);
        $return_date = Carbon::parse($booking->return_date);

        $days = (int) ceil($hike_date->diffInDays($return_date));
        if ($days === 0) $days = 1;

        $pricing = $this->getMountainPricing($booking->mountain_id);

        $totalPrice = $days * $booking->team_size * $pricing['ticket_price'];


        return view('booking-payment', compact('booking', 'totalPrice'));
    }

    public function approve($id)
    {
        $updated = DB::table('mountain_bookings')
            ->where('id', $id)
            ->where('status', 'pending')
            ->update([
                'status' => 'active',
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil disetujui dan tiket telah aktif.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal menyetujui pemesanan. Data tidak ditemukan atau status bukan pending.'
        ], 400);
    }

    public function downloadTicket($id)
    {
        $booking = DB::table('mountain_bookings as mb')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select(
                'mb.*',
                'm.name as mountain_name'
            )
            ->where('mb.id', $id)
            ->where('mb.user_id', Auth::id())
            ->first();

        if (!$booking) {
            abort(404);
        }

        return view('booking-ticket', compact('booking'));
    }

    public function dashboardIndex()
    {
        return view('dashboard.pages.bookings.index');
    }

    public function getData(Request $request)
    {
        $mountainId = Auth::user()->mountain_id;

        $search = $request->get('search', '');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);

        $query = DB::table('mountain_bookings as mb')
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select(
                'mb.id',
                'u.name as user_name',
                'u.email',
                'm.name as mountain_name',
                'mb.hike_date',
                'mb.return_date',
                'mb.team_size',
                'mb.status',
                'mb.checkin_time',
                'mb.checkout_time'
            )
            ->where('mb.mountain_id', $mountainId);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('mb.id', 'LIKE', "%{$search}%")
                    ->orWhere('u.name', 'LIKE', "%{$search}%")
                    ->orWhere('u.email', 'LIKE', "%{$search}%")
                    ->orWhere('m.name', 'LIKE', "%{$search}%");
            });
        }

        $totalRecords = $query->count();

        $bookings = $query
            ->orderBy('mb.created_at', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $data = $bookings->map(function ($b) {

            return [
                'id' => $b->id,
                'user_name' => $b->user_name,
                'email' => $b->email,
                'mountain_name' => $b->mountain_name,
                'team_size' => $b->team_size,
                'status' => $b->status,

                'hike_date' => $b->hike_date
                    ? date('d M Y', strtotime($b->hike_date))
                    : '-',

                'return_date' => $b->return_date
                    ? date('d M Y', strtotime($b->return_date))
                    : '-',

                'checkin_time' => $b->checkin_time
                    ? date('d M Y H:i', strtotime($b->checkin_time))
                    : '-',

                'checkout_time' => $b->checkout_time
                    ? date('d M Y H:i', strtotime($b->checkout_time))
                    : '-',
            ];
        });

        return response()->json([
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    public function generateQr($id)
    {
        $booking = DB::table('mountain_bookings')->where('id', $id)->first();

        $code = ($booking && $booking->qr_code) ? $booking->qr_code : (string) $id;

        $qr = QrCode::size(200)->margin(1)->generate($code);
        return response($qr)->header('Content-Type', 'image/svg+xml');
    }

    public function scanData($qr_code)
    {
        $mountainId = Auth::user()->mountain_id;
        
        $booking = DB::table('mountain_bookings as b')
            ->join('users as u', 'b.user_id', '=', 'u.id')
            ->select('b.*', 'u.name as leader_name', 'u.phone as leader_phone', 'u.nik as leader_nik')
            ->where('b.qr_code', $qr_code) 
            ->where('b.mountain_id', $mountainId)
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak valid / bukan untuk lokasi wisata ini.']);
        }

        if ($booking->status === 'active') {
            $today = now()->toDateString();
            if ($booking->hike_date !== $today) {
                $formattedDate = \Carbon\Carbon::parse($booking->hike_date)->format('d F Y');
                return response()->json([
                    'success' => false,
                    'message' => "Check-in ditolak! Tiket ini untuk tanggal $formattedDate, bukan hari ini."
                ]);
            }

            $members = json_decode($booking->members, true) ?: [];
            $leader = [
                'name' => $booking->leader_name, 'nik' => $booking->leader_nik, 'phone' => $booking->leader_phone, 'is_leader' => true
            ];
            array_unshift($members, $leader);

            $activeDeviceIds = DB::table('mountain_hiker_status')->where('mountain_id', $mountainId)->where('status', 'active')->pluck('device_id');
            $devices = DB::table('mountain_devices')->where('mountain_id', $mountainId)->whereNotIn('id', $activeDeviceIds)->select('id', 'battery_level')->get();

            return response()->json(['success' => true, 'mode' => 'checkin', 'booking' => $booking, 'members' => $members, 'devices' => $devices]);

        } elseif ($booking->status === 'checked_in') {
            $checkinTime = Carbon::parse($booking->checkin_time);
            $durationMinutes = $checkinTime->diffInMinutes(now());

            $linkedDevices = DB::table('mountain_hiker_status as hs')
                ->join('mountain_devices as d', 'hs.device_id', '=', 'd.id')
                ->where('hs.booking_id', $booking->id)->where('hs.status', 'active')
                ->select('hs.hiker_name', 'd.id as device_id')
                ->get();

            return response()->json(['success' => true, 'mode' => 'checkout', 'booking' => $booking, 'duration_minutes' => $durationMinutes, 'linked_devices' => $linkedDevices]);
        }

        return response()->json(['success' => false, 'message' => 'Status tiket: ' . strtoupper($booking->status) . '. Tidak dapat diproses.']);
    }

    public function processCheckin(Request $request, $id)
    {
        $devicesAssigned = $request->input('devices', []);
        $membersData = $request->input('members_data', []);

        DB::table('mountain_bookings')->where('id', $id)->update([
            'checkin_time' => now(), 'status' => 'checked_in', 'updated_at' => now()
        ]);

        $mountainId = Auth::user()->mountain_id;
        $deviceAssignedCount = 0;

        foreach ($devicesAssigned as $key => $deviceId) {
            if (!empty($deviceId)) {
                $member = $membersData[$key];
                DB::table('mountain_hiker_status')->insert([
                    'booking_id' => $id, 'mountain_id' => $mountainId, 'device_id' => $deviceId,
                    'hiker_name' => $member['name'] ?? '', 'hiker_nik' => $member['nik'] ?? '', 'hiker_phone' => $member['phone'] ?? '',
                    'status' => 'active', 'started_at' => now(), 'created_at' => now(), 'updated_at' => now(),
                ]);
                $deviceAssignedCount++;
            }
        }

        return response()->json(['success' => true, 'message' => "Berhasil Check-in! $deviceAssignedCount Device ditautkan."]);
    }

    public function processCheckout($id)
    {
        $booking = DB::table('mountain_bookings')->where('id', $id)->first();
        if(!$booking) return response()->json(['success'=>false]);

        $checkinTime = Carbon::parse($booking->checkin_time);
        $durationMinutes = $checkinTime->diffInMinutes(now());

        DB::table('mountain_bookings')->where('id', $id)->update([
            'checkout_time' => now(), 'total_duration_minutes' => $durationMinutes, 'status' => 'completed', 'updated_at' => now()
        ]);

        DB::table('mountain_hiker_status')->where('booking_id', $id)->where('status', 'active')
            ->update(['status' => 'inactive', 'ended_at' => now(), 'updated_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Berhasil Check-out. Semua device telah dilepas.']);
    }

    public function publicTrack(Request $request)
    {
        $code = $request->query('code');

        if (!$code) {
            return redirect('/')->with('error', 'Silakan masukkan Kode Tracking terlebih dahulu.');
        }

        $booking = DB::table('mountain_bookings as mb')
            ->join('users as u', 'mb.user_id', '=', 'u.id')
            ->join('mountains as m', 'mb.mountain_id', '=', 'm.id')
            ->select('mb.*', 'm.name as mountain_name', 'u.name as leader_name')
            ->where('mb.qr_code', $code)
            ->first();

        if (!$booking) {
            return redirect('/')->with('error', 'Kode Tracking tidak ditemukan. Periksa kembali kode yang Anda masukkan.');
        }

        $members = json_decode($booking->members, true) ?? [];
        array_unshift($members, ['name' => $booking->leader_name, 'role' => 'Ketua Rombongan']);

        return view('public-tracking', compact('booking', 'members', 'code'));
    }

    public function publicTrackApi($code)
    {
        $booking = DB::table('mountain_bookings')->where('qr_code', $code)->first();
        if (!$booking) return response()->json(['error' => 'Not found'], 404);

        $logs = DB::table('mountain_hiker_logs as hl')
            ->join('mountain_hiker_status as hs', 'hl.hiker_status_id', '=', 'hs.id')
            ->where('hs.booking_id', $booking->id)
            ->orderBy('hl.timestamp', 'asc')
            ->select('hl.latitude', 'hl.longitude', 'hl.timestamp', 'hl.heart_rate', 'hl.spo2', 'hl.stress_level', 'hs.hiker_name')
            ->get();

        $route = [];
        $latestHealth = [];

        foreach ($logs as $log) {
            if ($log->latitude && $log->longitude) {
                $route[] = [
                    'lat' => (float) $log->latitude,
                    'lng' => (float) $log->longitude,
                    'time' => $log->timestamp
                ];
            }

            $latestHealth[$log->hiker_name] = [
                'heart_rate' => $log->heart_rate,
                'spo2' => $log->spo2,
                'temperature' => $log->stress_level,
                'time' => Carbon::parse($log->timestamp)->format('H:i:s')
            ];
        }

        return response()->json([
            'route' => $route,
            'health' => $latestHealth
        ]);
    }
}
