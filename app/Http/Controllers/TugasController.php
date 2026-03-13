<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $daftar_tugas = Tugas::orderBy('created_at', 'desc')->get();
        return view('tugas.index', compact('daftar_tugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'jenis' => 'required|string',
            'deadline' => 'nullable|date'
        ]);

        Tugas::create([
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'deadline' => $request->deadline
        ]);

        return redirect()->back();
    }

    public function edit(Tugas $tugas)
    {
        return view('tugas.edit', compact('tugas'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        if ($request->has('judul')) {
            $request->validate([
                'judul' => 'required|max:255',
                'jenis' => 'required|string',
                'deadline' => 'nullable|date'
            ]);

            $tugas->update([
                'judul' => $request->judul,
                'jenis' => $request->jenis,
                'deadline' => $request->deadline
            ]);

            return redirect()->route('tugas.index');
        }

        $tugas->update(['sudah_selesai' => !$tugas->sudah_selesai]);
        return redirect()->back();
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();
        return redirect()->back();
    }
}