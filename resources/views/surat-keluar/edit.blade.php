@extends('layouts.app')

@section('title', 'Edit Surat Keluar')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-slate-900/40 backdrop-blur-md border border-purple-500/20 rounded-2xl p-6">

        <form action="{{ route('surat-keluar.update', $suratKeluar->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Nomor Surat
                </label>

                <input type="text"
                       name="nomor_surat"
                       value="{{ $suratKeluar->nomor_surat }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Tanggal Surat
                </label>

                <input type="date"
                       name="tanggal_surat"
                       value="{{ $suratKeluar->tanggal_surat }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Tujuan
                </label>

                <input type="text"
                       name="tujuan"
                       value="{{ $suratKeluar->tujuan }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Perihal
                </label>

                <input type="text"
                       name="perihal"
                       value="{{ $suratKeluar->perihal }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-lg">
                Update
            </button>

        </form>

    </div>

</div>

@endsection