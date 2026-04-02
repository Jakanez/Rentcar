<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    public function index(Request $request)
{
    $query = Booking::where('user_id', auth()->id());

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

    $sort = $request->sort == 'oldest' ? 'asc' : 'desc';

    $riwayat = $query
        ->orderBy('tanggal_mulai', $sort)
        ->paginate(5)
        ->withQueryString();

    return view('customer.riwayat.index', compact('riwayat'));
}
}