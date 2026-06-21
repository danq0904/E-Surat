@extends('layouts.app')

@section('title', 'Tambah Surat Masuk')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-slate-900 border border-purple-500/20 rounded-2xl p-6">

        <form action="{{ route('surat-masuk.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Nomor Surat
                </label>

                <input type="text"
                       name="nomor_surat"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Tanggal Surat
                </label>

                <input type="date"
                       name="tanggal_surat"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Pengirim
                </label>

                <input type="text"
                       name="pengirim"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-purple-300">
                    Perihal
                </label>

                <input type="text"
                       name="perihal"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-purple-300">
                    File Surat (PDF)
                </label>

                <input type="file"
                       name="file_surat"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div class="flex gap-3">

                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-lg">
                    Simpan
                </button>

                <a href="{{ route('surat-masuk.index') }}"
                    class="bg-slate-700 hover:bg-slate-600 px-5 py-3 rounded-lg">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection