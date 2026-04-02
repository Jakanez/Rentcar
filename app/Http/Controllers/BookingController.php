<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Motor;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{

    public function index()
    {
        $riwayat = Booking::where('user_id', auth()->id())->get();

        return view('customer.riwayat.index', compact('riwayat'));
    }

    public function create(Request $request)
    {
        $jenis = $request->jenis;

        $mobils = [];
        $motors = [];

        if ($jenis == 'mobil') {
            $mobils = Mobil::all();
        }

        if ($jenis == 'motor') {
            $motors = Motor::all();
        }

        return view('customer.booking.create', compact('jenis', 'mobils', 'motors'));
    }

    public function store(Request $request)
    {
        if ($request->mobil_id && $request->motor_id) {
            return back()->with('error', 'Pilih salah satu kendaraan: Mobil atau Motor.');
        }

        if (!$request->mobil_id && !$request->motor_id) {
            return back()->with('error', 'Pilih salah satu kendaraan terlebih dahulu.');
        }

        if ($request->mobil_id) {
            $mobil = Mobil::find($request->mobil_id);
            $harga = $mobil->harga_per_hari;
        } else {
            $motor = Motor::find($request->motor_id);
            $harga = $motor->harga_per_hari;
        }

        $mulai = strtotime($request->tanggal_mulai);
        $selesai = strtotime($request->tanggal_selesai);
        $lama = ($selesai - $mulai) / (60 * 60 * 24);

        $total = $lama * $harga;

        Booking::create([
            'user_id' => auth()->id(),
            'mobil_id' => $request->mobil_id,
            'motor_id' => $request->motor_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total_harga' => $total,
            'status' => 'belum_bayar'
        ]);

        $motor = Motor::find($request->motor_id);
        $mobil = Mobil::find($request->mobil_id);

        if ($motor) {
            if ($motor->stok <= 0) {
                return back()->with('error', 'Motor tidak tersedia');
            }

            $motor->decrement('stok');
        }

        if ($mobil) {
            if ($mobil->stok <= 0) {
                return back()->with('error', 'Mobil tidak tersedia');
            }

            $mobil->decrement('stok');
        }

        return redirect('/customer/riwayat');
    }

    public function adminIndex(Request $request)
    {
        $bookings = Booking::with('user')->latest()->get();

        Booking::where('status', 'belum_bayar')->update([
            'status' => 'diproses'
        ]);

        $query = Booking::query();

        if ($request->filter == 'hari') {
            $query->whereDate('tanggal_mulai', Carbon::today());
        }

        if ($request->filter == 'minggu') {
            $query->whereBetween('tanggal_mulai', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        }

        if ($request->filter == 'bulan') {
            $query->whereMonth('tanggal_mulai', Carbon::now()->month);
        }

        if ($request->search) {
            $query->whereHas('mobil', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })
            ->orWhereHas('motor', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->sort == 'terbaru') {
            $query->orderBy('tanggal_mulai', 'desc');
        }

        if ($request->sort == 'terlama') {
            $query->orderBy('tanggal_mulai', 'asc');
        }

        if ($request->nama) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->nama . '%');
        });
    }
    
        $bookings = $query->simplePaginate(5)->withQueryString();

        return view('admin.booking.index', compact('bookings'));
    }

    public function bayar($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'sudah_bayar';
        $booking->save();

        return redirect()->back();
    }

    public function dashboard()
    {
        if (auth()->user()->email !== 'admin@gmail.com') {
            abort(403);
        }

        $notif = Booking::where('status', 'belum_bayar')->count();

        $bookings = Booking::selectRaw('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $labels = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $data[] = $bookings[$i] ?? 0;
        }

        return view('admin.dashboard', compact('notif', 'labels', 'data'));
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $mobils = Mobil::all();
        $motors = Motor::all();

        return view('admin.booking.edit', compact('booking', 'mobils', 'motors'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->mobil_id) {
            $mobil = Mobil::find($booking->mobil_id);
            $harga = $mobil->harga_per_hari;
        } else {
            $motor = Motor::find($booking->motor_id);
            $harga = $motor->harga_per_hari;
        }

        $mulai = strtotime($request->tanggal_mulai);
        $selesai = strtotime($request->tanggal_selesai);
        $lama = ($selesai - $mulai) / (60 * 60 * 24);

        $total = $lama * $harga;

        $booking->update([
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total_harga' => $total
        ]);

        return redirect('/admin/booking');
    }

    public function destroy($id)
    {
        Booking::destroy($id);

        return redirect('/admin/booking');
    }

    public function struk($id)
    {
        $booking = Booking::with(['mobil', 'motor'])->findOrFail($id);

        $path = public_path('images/IconOnly_Transparent_NoBuffer.png');
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

        $pdf = Pdf::loadView('admin.booking.struk', compact('booking', 'logo'));

        return $pdf->download('struk-booking-' . $booking->id . '.pdf');
    }
}