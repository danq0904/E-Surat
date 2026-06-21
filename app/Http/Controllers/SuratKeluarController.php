<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->keyword;

    $suratKeluar = SuratKeluar::where(
        'user_id',
        Auth::id()
    )
    ->when($keyword, function ($query) use ($keyword) {

        $query->where(function ($q) use ($keyword) {

            $q->where('nomor_surat', 'like', "%{$keyword}%")
              ->orWhere('tujuan', 'like', "%{$keyword}%")
              ->orWhere('perihal', 'like', "%{$keyword}%");

        });

    })
    ->latest()
    ->get();

    return view('surat-keluar.index', compact(
        'suratKeluar',
        'keyword'
    ));
}

    public function create()
    {
        return view('surat-keluar.create');
    }

    public function store(Request $request)
    {
        try {

            $data = $request->validate([
                'nomor_surat' => 'required',
                'tanggal_surat' => 'required',
                'tujuan' => 'required',
                'perihal' => 'required',
                'file_surat' => 'nullable|file|mimes:pdf|max:2048'
            ]);

            if ($request->hasFile('file_surat')) {

                $data['file_surat'] = $request
                    ->file('file_surat')
                    ->store('surat-keluar', 'public');
            }
            $data['user_id'] = Auth::id();

            SuratKeluar::create($data);

            return redirect()
                ->route('surat-keluar.index')
                ->with('success', 'Surat keluar berhasil ditambahkan');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }

    public function show(SuratKeluar $suratKeluar)
    {
        //
    }

    public function edit($id)
{
    $suratKeluar = SuratKeluar::where(
        'user_id',
        Auth::id()
    )->findOrFail($id);

    return view('surat-keluar.edit', compact('suratKeluar'));
}

    public function update(Request $request, $id)
{
    $suratKeluar = SuratKeluar::where(
        'user_id',
        Auth::id()
    )->findOrFail($id);

    $data = $request->validate([
        'nomor_surat' => 'required',
        'tanggal_surat' => 'required',
        'tujuan' => 'required',
        'perihal' => 'required',
    ]);

    $suratKeluar->update($data);

    return redirect()
        ->route('surat-keluar.index')
        ->with('success', 'Data berhasil diupdate');
}

    public function destroy($id)
{
    $suratKeluar = SuratKeluar::where(
        'user_id',
        Auth::id()
    )->findOrFail($id);

    $suratKeluar->delete();

    return redirect()
        ->route('surat-keluar.index')
        ->with('success', 'Data berhasil dihapus');
}
}