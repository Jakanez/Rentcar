<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;
use App\Models\Booking;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::where('is_approved', 1)
            ->latest()
            ->get();

        return view('customer.ulasan.index', compact('ulasans'));
    }

    public function store(Request $request)
{
    $request->validate([
        'komentar' => 'required',
        'rating' => 'required|integer|min:1|max:5'
    ]);

    $pernahBooking = Booking::where('user_id', auth()->id())->exists();

    if(!$pernahBooking){
        return back()->with('error','Harus booking dulu!');
    }

    Ulasan::create([
        'user_id' => auth()->id(),
        'komentar' => $request->komentar,
        'rating' => $request->rating,
        'is_approved' => 0
    ]);

    return back()->with('success','Ulasan berhasil dikirim!');
}

    public function admin()
    {
        $ulasans = Ulasan::latest()->get();
        return view('admin.ulasan.index', compact('ulasans'));
    }

    public function approve($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->update(['is_approved'=>1]);

        return back();
    }

    public function destroy($id)
{
    $ulasan = Ulasan::findOrFail($id);
    $ulasan->delete();

    return redirect()->back()->with('success', 'Ulasan berhasil dihapus');
}
}