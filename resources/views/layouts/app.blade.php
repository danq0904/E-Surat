<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Administrasi Surat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

    <div class="flex">

        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-slate-900 border-r border-purple-500/20 flex flex-col">

    <!-- Logo -->
    <div class="p-6">
        <h1 class="text-2xl font-bold text-purple-400">
            E-SURAT
        </h1>

        <p class="text-sm text-slate-400">
            Sistem Administrasi Surat
        </p>
    </div>

    <!-- Menu -->
    <nav class="px-4 space-y-2 flex-1">

        <a href="/dashboard"
            class="block px-4 py-3 rounded-xl hover:bg-purple-600 transition">
            Dashboard
        </a>

        <a href="/surat-masuk"
            class="block px-4 py-3 rounded-xl hover:bg-purple-600 transition">
            Surat Masuk
        </a>

        <a href="{{ route('surat-keluar.index') }}"
            class="block px-4 py-3 rounded-xl hover:bg-purple-600 transition">
            Surat Keluar
        </a>

    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-purple-500/20">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="w-full text-left px-4 py-3 rounded-xl
                       bg-red-500/10 text-red-400
                       hover:bg-red-500 hover:text-white transition">

                Logout

            </button>
        </form>

    </div>

</aside>

        <!-- Main Content -->
        <main class="flex-1 p-12">

            @yield('content')

        </main>

    </div>
    

</body>
</html>