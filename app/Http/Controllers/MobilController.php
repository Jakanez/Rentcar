<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $query = Mobil::query();

        if ($request->search) {
            $query->where('nama', 'like', '%'.$request->search.'%')
                ->orWhere('merk', 'like', '%'.$request->search.'%');
        }

        $mobils = $query->simplePaginate(3)->withQueryString();

        return view('admin.mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('admin.mobil.create');
    }

    public function store(Request $request)
{
    $foto = null;

    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('mobil','public');
    }

    Mobil::create([
        'nama' => $request->nama,
        'merk' => $request->merk,
        'harga_per_hari' => $request->harga_per_hari,
        'stok' => $request->stok,
        'keterangan' => $request->keterangan,
        'foto' => $foto
    ]);

    return redirect('/admin/mobil');
}

    public function edit($id)
{
    $mobil = Mobil::findOrFail($id);
    return view('admin.mobil.edit', compact('mobil'));
}

    public function update(Request $request, $id)
{
    $mobil = Mobil::find($id);

    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('mobil','public');
        $mobil->foto = $foto;
    }

    $mobil->nama = $request->nama;
    $mobil->merk = $request->merk;
    $mobil->harga_per_hari = $request->harga_per_hari;
    $mobil->stok = $request->stok;
    $mobil->keterangan = $request->keterangan;

    $mobil->save();

    return redirect('/admin/mobil');
    }

    public function destroy($id)
    {
        $mobil = Mobil::find($id);
        $mobil->delete();

        return redirect('/admin/mobil');
    }
}
