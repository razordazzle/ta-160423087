<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Singgah | @yield('title','Dashboard')</title>
    @php($versiIkon = @filemtime(public_path('brand/logo.png')) ?: 1)
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('brand/favicon-32.png') }}?v={{ $versiIkon }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-background font-body text-gray-900">
@php($menu = [
    ['route' => 'admin.dashboard', 'aktif' => 'admin.dashboard', 'label' => 'Dashboard'],
    ['route' => 'admin.destinasi.index', 'aktif' => 'admin.destinasi.*', 'label' => 'Destinasi'],
    ['route' => 'admin.kategori.index', 'aktif' => 'admin.kategori.*', 'label' => 'Kategori'],
    ['route' => 'admin.fasilitas.index', 'aktif' => 'admin.fasilitas.*', 'label' => 'Fasilitas'],
    ['route' => 'admin.bobot.edit', 'aktif' => 'admin.bobot.*', 'label' => 'Bobot Default'],
])
<div class="min-h-screen lg:flex">
    {{-- Sidebar (desktop) --}}
    <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-white border-r border-gray-100 px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-2">
            <img src="{{ asset('brand/logo-mark.png') }}" alt="" class="w-8 h-8">
            <span class="font-brand text-xl text-gray-900">Singgah</span>
            <span class="ml-1 text-[11px] font-bold uppercase tracking-wider text-secondary bg-secondary/10 rounded-md px-1.5 py-0.5">Admin</span>
        </a>
        <nav class="mt-8 flex flex-col gap-1">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs($item['aktif']) ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="mt-auto flex flex-col gap-1">
            <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl text-sm text-gray-600 hover:bg-gray-50">Lihat Situs</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2.5 rounded-xl text-sm text-red-600 hover:bg-red-50">Logout</button>
            </form>
        </div>
    </aside>

    {{-- Top bar (mobile) --}}
    <header class="lg:hidden bg-white border-b border-gray-100">
        <div class="flex items-center justify-between px-4 py-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <img src="{{ asset('brand/logo-mark.png') }}" alt="" class="w-7 h-7">
                <span class="font-brand text-lg text-gray-900">Singgah</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-secondary bg-secondary/10 rounded-md px-1.5 py-0.5">Admin</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-600 font-medium">Logout</button>
            </form>
        </div>
        <nav class="flex gap-2 overflow-x-auto px-4 pb-3">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="shrink-0 px-3 py-1.5 rounded-full text-sm {{ request()->routeIs($item['aktif']) ? 'bg-primary text-white' : 'bg-slate-100 text-gray-600' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </header>

    <main class="flex-1 min-w-0 px-4 py-6 lg:px-10 lg:py-8">
        <h1 class="text-2xl lg:text-[28px] font-heading font-bold text-gray-900">@yield('title')</h1>
        @hasSection('subtitle')
            <p class="mt-1 text-sm text-gray-500">@yield('subtitle')</p>
        @endif

        @if (session('pesan'))
            <div class="mt-5 flex items-center gap-2 bg-primary/10 text-primary text-sm font-medium rounded-lg px-4 py-3">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0"><path d="M20 6 9 17l-5-5"/></svg>
                {{ session('pesan') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mt-5 bg-red-50 text-red-600 text-sm font-medium rounded-lg px-4 py-3">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
