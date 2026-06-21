<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $suratMasuk = SuratMasuk::where('user_id', Auth::id())
            ->when($keyword, function ($query) use ($keyword) {

                $query->where(function ($q) use ($keyword) {

                    $q->where('nomor_surat', 'like', "%{$keyword}%")
                      ->orWhere('pengirim', 'like', "%{$keyword}%")
                      ->orWhere('perihal', 'like', "%{$keyword}%");

                });

            })
            ->latest()
            ->get();

        return view('surat-masuk.index', compact(
            'suratMasuk',
            'keyword'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('surat-masuk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $request->validate([
                'nomor_surat' => 'required',
                'tanggal_surat' => 'required',
                'pengirim' => 'required',
                'perihal' => 'required',
                'file_surat' => 'nullable|file|mimes:pdf|max:2048'
            ]);

            if ($request->hasFile('file_surat')) {

                $data['file_surat'] = $request
                    ->file('file_surat')
                    ->store('surat-masuk', 'public');
            }

            $data['user_id'] = Auth::id();

            SuratMasuk::create($data);

            return redirect()
                ->route('surat-masuk.index')
                ->with('success', 'Surat berhasil ditambahkan');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratMasuk $suratMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $suratMasuk = SuratMasuk::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        return view('surat-masuk.edit', compact('suratMasuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $suratMasuk = SuratMasuk::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $data = $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required',
            'pengirim' => 'required',
            'perihal' => 'required',
        ]);

        $suratMasuk->update($data);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $suratMasuk = SuratMasuk::where(
            'user_id',
            Auth::id()
        )->findOrFail($id);

        $suratMasuk->delete();

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Data berhasil dihapus');
    }
}