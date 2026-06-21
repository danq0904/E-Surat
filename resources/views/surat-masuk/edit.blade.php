@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-slate-900/40 backdrop-blur-md border border-purple-500/20 rounded-2xl p-6">

        <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Nomor Surat
                </label>

                <input type="text"
                       name="nomor_surat"
                       value="{{ $suratMasuk->nomor_surat }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Tanggal Surat
                </label>

                <input type="date"
                       name="tanggal_surat"
                       value="{{ $suratMasuk->tanggal_surat }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Pengirim
                </label>

                <input type="text"
                       name="pengirim"
                       value="{{ $suratMasuk->pengirim }}"
                       class="w-full bg-slate-800 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Perihal
                </label>

                <input type="text"
                       name="perihal"
                       value="{{ $suratMasuk->perihal }}"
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