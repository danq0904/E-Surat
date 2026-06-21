@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('content')

<div class="flex justify-between items-center mb-6">
    <a href="{{ route('surat-keluar.create') }}"
        class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-lg">
        + Tambah Surat
    </a>
    <form method="GET"
          action="{{ route('surat-keluar.index') }}">

        <input type="text"
               name="keyword"
               value="{{ request('keyword') }}"
               placeholder="Cari surat..."
               class="bg-slate-800 border border-slate-600
                      rounded-lg px-4 py-2 text-white">

        <button type="submit"
                class="bg-cyan-600 hover:bg-cyan-700
                       px-4 py-2 rounded-lg ml-2">
            Cari
        </button>
        <a href="{{ route('surat-keluar.index') }}"
   class="bg-slate-600 hover:bg-slate-700
          px-4 py-2 rounded-lg ml-2">
    Reset
</a>

    </form>
</div>

<div class="bg-slate-900/40 backdrop-blur-md border border-purple-500/20 text-white rounded-xl shadow-lg overflow-hidden">

@if(session('success'))
<div class="mb-4 bg-green-500/20 border border-green-500/30 text-green-200 px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

    <table class="w-full">

        <thead class="bg-white/10 text-purple-200">
            <tr class="border-b border-white/10">
                <th class="p-3">No</th>
                <th class="p-3">Nomor Surat</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Tujuan</th>
                <th class="p-3">Perihal</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($suratKeluar as $surat)

            <tr class="border-b">

                <td class="p-3">
                    {{ $loop->iteration }}
                </td>

                <td class="p-3">
                    {{ $surat->nomor_surat }}
                </td>

                <td class="p-3">
                    {{ $surat->tanggal_surat }}
                </td>

                <td class="p-3">
                    {{ $surat->tujuan }}
                </td>

                <td class="p-3">
                    {{ $surat->perihal }}
                </td>

                <td class="p-3 flex gap-2">

                    <a href="{{ route('surat-keluar.edit', $surat->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                        Edit
                    </a>

                    <form action="{{ route('surat-keluar.destroy', $surat->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus data ini?')">

                        @csrf
                        @method('DELETE')

                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="6" class="p-4 text-center">
                    Belum ada data surat keluar
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection