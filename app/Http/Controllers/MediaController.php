<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::latest()->get();
        return view('admin.media.index', compact('media'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'foto' => 'required|image'
        ]);

        $path = $request->file('foto')->store('media','public');

        Media::create([
            'judul' => $request->judul,
            'foto' => $path
        ]);

        return redirect('/admin/media');
    }

    public function destroy($id)
    {
        Media::findOrFail($id)->delete();
        return back();
    }
}