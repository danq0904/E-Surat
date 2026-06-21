@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-10">

    <h1 class="text-5xl font-bold text-purple-300 mb-3">
        Dashboard
    </h1>

    <p class="text-slate-400 text-xl">
        Selamat datang kembali!
        <p class="font-semibold text-purple-300">
        {{ Auth::user()->name }}
    </p>
    </p>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    <!-- Surat Masuk -->
<div class="relative overflow-hidden
            bg-slate-900/40
            backdrop-blur-md
            border border-purple-500/50
            rounded-[40px]
            p-6">

    <div class="flex items-center gap-8">

        <div class="w-24 h-24
                    rounded-full
                    border border-purple-500/50
                    flex items-center justify-center
                    flex-shrink-0">

            <img src="{{ asset('images/masuk.png') }}"
                 alt="Surat Masuk"
                 class="w-14 h-14 object-contain">

        </div>

        <div>

            <h3 class="text-2xl font-semibold text-white">
                Total Surat Masuk
            </h3>

            <p class="text-4xl font-bold text-purple-300 mt-4">
                {{ $totalSuratMasuk }}
            </p>

        </div>

    </div>

</div>

    <!-- Surat Keluar -->

<div class="relative overflow-hidden
            bg-slate-900/40
            backdrop-blur-md
            border border-cyan-500/50
            rounded-[40px]
            p-6">

    <div class="flex items-center gap-8">

        <div class="w-24 h-24
                    rounded-full
                    border border-cyan-500/50
                    flex items-center justify-center
                    flex-shrink-0">

            <img src="{{ asset('images/keluar.png') }}"
                 alt="Surat Keluar"
                 class="w-14 h-14 object-contain">

        </div>

        <div>

            <h3 class="text-2xl font-semibold text-white">
                Total Surat Keluar
            </h3>

            <p class="text-4xl font-bold text-cyan-300 mt-4">
                {{ $totalSuratKeluar }}
            </p>

        </div>

    </div>

</div>

</div>

<!-- Ringkasan -->

<div class="mt-10
            bg-slate-900/40
            backdrop-blur-md
            border border-purple-500/40
            rounded-[40px]
            p-6">

    <div class="flex items-center gap-4 mb-4">

        <img src="{{ asset('images/sum.png') }}"
             alt="ARSIP"
             class="w-16 h-16 object-contain">

        <h2 class="text-2xl font-bold">
            Ringkasan Sistem
        </h2>

    </div>

    <div class="space-y-8">

        <div class="flex justify-between items-center border-b border-white/10 pb-2">

            <span class="text-xl text-slate-300">
                Total Surat Masuk
            </span>

            <span class="text-xl font-bold text-purple-300">
                {{ $totalSuratMasuk }}
            </span>

        </div>

        <div class="flex justify-between items-center border-b border-white/10 pb-2">

            <span class="text-xl text-slate-300">
                Total Surat Keluar
            </span>

            <span class="text-xl font-bold text-cyan-300">
                {{ $totalSuratKeluar }}
            </span>

        </div>

        <div class="flex justify-between items-center">

            <span class="text-xl text-slate-300">
                Total Arsip
            </span>

            <span class="text-xl font-bold text-white">
                {{ $totalSuratMasuk + $totalSuratKeluar }}
            </span>

        </div>

    </div>

</div>


@endsection