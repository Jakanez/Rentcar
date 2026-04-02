<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::query();

        if ($request->search) {
            $query->where('nama', 'like', '%'.$request->search.'%')
                ->orWhere('merk', 'like', '%'.$request->search.'%');
        }

        $motors = $query->simplePaginate(3)->withQueryString();
        
        return view('admin.motor.index', compact('motors'));
    }

    public function create()
    {
        return view('admin.motor.create');
    }

    public function store(Request $request)
{
    $foto = null;

    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('motor','public');
    }

    Motor::create([
        'nama' => $request->nama,
        'merk' => $request->merk,
        'harga_per_hari' => $request->harga_per_hari,
        'stok' => $request->stok,
        'keterangan' => $request->keterangan,
        'foto' => $foto
    ]);

    return redirect('/admin/motor');
}

    public function edit($id)
{
    $motor = Motor::findOrFail($id);
    return view('admin.motor.edit', compact('motor'));
}

    public function update(Request $request, $id)
    {
    $motor = Motor::find($id);

    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('motor','public');
        $motor->foto = $foto;
    }

    $motor->nama = $request->nama;
    $motor->merk = $request->merk;
    $motor->harga_per_hari = $request->harga_per_hari;
    $motor->stok = $request->stok;
    $motor->keterangan = $request->keterangan;

    $motor->save();

    return redirect('/admin/motor');
    }

    public function destroy($id)
    {
    $motor = Motor::find($id);
    $motor->delete();

    return redirect('/admin/motor');
    }
}
