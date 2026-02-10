<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SmartPresensi' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    @php($user = auth()->user())
    @php($profile = \App\Models\SchoolProfile::query()->first())
    <div class="flex min-h-screen">
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col fixed h-full z-10">
            <div class="p-6 flex items-center gap-3">
                <div class="bg-indigo-600 p-2 rounded-lg w-10 h-10 flex items-center justify-center overflow-hidden shrink-0">
                    @if($profile?->logo)
                        <img src="{{ $profile->logo }}" alt="School Logo" class="w-full h-full object-contain bg-white" />
                    @else
                        <span class="text-white font-bold">SP</span>
                    @endif
                </div>
                <span class="font-bold text-lg text-slate-800 truncate">SmartPresensi</span>
            </div>

            <nav class="flex-1 px-4 space-y-2 mt-4 text-sm">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 border-r-4 border-blue-600' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('scan') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('scan') ? 'bg-purple-50 text-purple-700 border-r-4 border-purple-600' : 'text-slate-600 hover:bg-purple-50 hover:text-purple-600' }}">
                    <i data-lucide="scan-line" class="w-5 h-5"></i>
                    <span>Scanner</span>
                </a>
                <a href="{{ route('attendance') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('attendance') ? 'bg-emerald-50 text-emerald-700 border-r-4 border-emerald-600' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-600' }}">
                    <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                    <span>Manajemen Absen</span>
                </a>
                @if($user && $user->role === 'SUPERADMIN')
                    <a href="{{ route('management') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('management') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        <i data-lucide="database" class="w-5 h-5"></i>
                        <span>Master Data</span>
                    </a>
                    <a href="{{ route('accounts') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('accounts') ? 'bg-rose-50 text-rose-700 border-r-4 border-rose-600' : 'text-slate-600 hover:bg-rose-50 hover:text-rose-600' }}">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                        <span>Tambah Pengguna</span>
                    </a>
                    <a href="{{ route('whatsapp') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('whatsapp') ? 'bg-green-50 text-green-700 border-r-4 border-green-600' : 'text-slate-600 hover:bg-green-50 hover:text-green-600' }}">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        <span>WhatsApp Settings</span>
                    </a>
                @endif
                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all {{ request()->routeIs('profile') ? 'bg-sky-50 text-sky-700 border-r-4 border-sky-600' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-600' }}">
                    <i data-lucide="school" class="w-5 h-5"></i>
                    <span>School Profile</span>
                </a>
            </nav>

            <div class="p-4 border-t">
                <div class="mb-4 px-4">
                    <p class="text-sm font-semibold text-slate-800">{{ $user?->name }}</p>
                    <p class="text-xs text-slate-500">{{ $user?->role }}</p>
                </div>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center gap-3 px-4 py-2 w-full text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 md:ml-64 p-6">
            @yield('content')
        </main>
    </div>

    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
