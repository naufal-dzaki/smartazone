<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function index(){
        $user = Auth::user();

        return view('booking', compact('user'));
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
            'members' => ['nullable', 'string'], // Changed from array to string (JSON)
        ]);

        $userId = Auth::id();
        $mountainId = (int) request('mountain_id', 1);
        $hike_date = Carbon::parse(request('hike_date'));
        $return_date = Carbon::parse(request('return_date'));
        $teamSize = (int) request('team_size');

        // Decode the JSON string members
        $members = json_decode(request('members', '[]'), true);

        $totalDurationMinutes = $return_date->diffInMinutes($hike_date);

        $bookingId = DB::table('mountain_bookings')->insertGetId([
            'user_id' => $userId,
            'mountain_id' => $mountainId,
            'hike_date' => $hike_date->toDateString(),
            'return_date' => $return_date->toDateString(),
            'team_size' => $teamSize,
            'members' => json_encode($members),
            'status' => 'pending',
            'qr_code' => '',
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

        $entranceFee = $days * 25000;
        $climberFee = $booking->team_size * 150000;
        $totalPrice = $entranceFee + $climberFee;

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


    public function checkin($id)
    {
        DB::table('mountain_bookings')
            ->where('id', $id)
            ->update([
                'checkin_time' => now(),
                'status' => 'checked_in',
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaki berhasil check-in'
        ]);
    }


    public function checkout($id)
    {
        $booking = DB::table('mountain_bookings')->where('id', $id)->first();

        $durationMinutes = $booking->total_duration_minutes;
        $checkoutTime = now();

        if ($booking->checkin_time) {
            $checkinTime = Carbon::parse($booking->checkin_time);
            $durationMinutes = $checkinTime->diffInMinutes($checkoutTime);
        }

        DB::table('mountain_bookings')
            ->where('id', $id)
            ->update([
                'checkout_time' => $checkoutTime,
                'total_duration_minutes' => $durationMinutes,
                'status' => 'completed',
                'updated_at' => now()
            ]);

        DB::table('mountain_hiker_status')
            ->where('booking_id', $id)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'ended_at' => now(),
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaki berhasil check-out'
        ]);
    }

    public function generateQr($id)
    {
        $qr = QrCode::size(200)->margin(1)->generate((string) $id);
        return response($qr)->header('Content-Type', 'image/svg+xml');
    }

    public function scanQr(Request $request)
    {
        $id = (int) $request->input('id');
        $booking = DB::table('mountain_bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'QR Code tidak valid atau data tidak ditemukan.']);
        }

        if ($booking->status === 'active') {
            DB::table('mountain_bookings')->where('id', $id)->update([
                'checkin_time' => now(),
                'status' => 'checked_in',
                'updated_at' => now()
            ]);
            return response()->json(['success' => true, 'message' => 'Berhasil CHECK-IN untuk Booking ID: #' . $id]);

        } elseif ($booking->status === 'checked_in') {
            $checkinTime = Carbon::parse($booking->checkin_time);
            $durationMinutes = $checkinTime->diffInMinutes(now());

            DB::table('mountain_bookings')->where('id', $id)->update([
                'checkout_time' => now(),
                'total_duration_minutes' => $durationMinutes,
                'status' => 'completed',
                'updated_at' => now()
            ]);

            DB::table('mountain_hiker_status')->where('booking_id', $id)->where('status', 'active')
                ->update(['status' => 'inactive', 'ended_at' => now(), 'updated_at' => now()]);

            return response()->json(['success' => true, 'message' => 'Berhasil CHECK-OUT untuk Booking ID: #' . $id]);

        } else {
            return response()->json(['success' => false, 'message' => 'Status tiket saat ini adalah: ' . strtoupper($booking->status) . '. Tidak dapat melakukan scan.']);
        }
    }
}
