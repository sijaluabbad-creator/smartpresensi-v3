@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-white text-slate-900">
    <nav class="fixed w-full bg-white/80 backdrop-blur-md z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-600 p-1.5 rounded-lg">
                        <span class="text-white font-bold">SP</span>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-800">SmartPresensi</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 tracking-tight mb-6">
                Sistem Absensi Sekolah
                <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                    Berbasis AI dan WhatsApp
                </span>
            </h1>
            <p class="mt-4 text-xl text-slate-600 max-w-2xl mx-auto mb-10">
                Digitalisasikan kehadiran siswa dan guru dengan teknologi QR Code, RFID, dan analisa AI.
                Notifikasi real time langsung ke WhatsApp orang tua.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}" class="flex items-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-full text-lg font-bold hover:bg-indigo-700 transition shadow-xl">
                    Masuk
                </a>
                <a href="#features" class="flex items-center gap-2 bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-full text-lg font-semibold hover:bg-slate-50 transition">
                    Pelajari Fitur
                </a>
            </div>
        </div>

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 opacity-30 pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
            <div class="absolute top-20 right-10 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
            <div class="absolute -bottom-8 left-1/2 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
        </div>
    </div>

    <div id="features" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">Fitur Unggulan</h2>
                <h3 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Semua yang Sekolah Anda Butuhkan
                </h3>
                <p class="mt-4 max-w-2xl text-xl text-slate-500 mx-auto">
                    SmartPresensi menggabungkan hardware dan software untuk efisiensi maksimal.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Multi Method Scanning</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Mendukung QR Code Scanner dan RFID Reader untuk proses absensi yang cepat dan akurat.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">WhatsApp Gateway</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Kirim notifikasi kehadiran secara otomatis ke WhatsApp orang tua siswa.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Gemini AI Analytics</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Analisa data kehadiran menggunakan AI untuk mendapatkan insight kedisiplinan.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Manajemen Terpusat</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Kelola data siswa, guru, dan kelas dalam satu dashboard.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Laporan Lengkap</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Rekap harian dan bulanan yang dapat diekspor untuk administrasi sekolah.
                    </p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Profil Sekolah Custom</h4>
                    <p class="text-slate-600 leading-relaxed">
                        Sesuaikan logo, visi, misi, dan identitas sekolah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-indigo-700 py-20">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-white mb-8">Siap Meningkatkan Kedisiplinan Sekolah?</h2>
            <div class="bg-white/10 p-8 rounded-2xl backdrop-blur-sm border border-white/20">
                <ul class="text-left text-indigo-100 space-y-3 mb-8 max-w-md mx-auto">
                    <li>Instalasi mudah dan cepat</li>
                    <li>Support QR dan RFID hardware</li>
                    <li>Laporan otomatis Excel dan PDF</li>
                </ul>
                <a href="{{ route('login') }}" class="inline-block bg-white text-indigo-700 px-8 py-4 rounded-full text-lg font-bold hover:bg-indigo-50 transition shadow-lg w-full sm:w-auto">
                    Masuk ke Dashboard Admin
                </a>
            </div>
        </div>
    </div>

    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-1 rounded">
                    <span class="text-white font-bold">SP</span>
                </div>
                <span class="font-bold text-white text-lg">SmartPresensi</span>
            </div>
            <p class="text-sm">&copy; {{ date('Y') }} SmartPresensi School System. All rights reserved.</p>
        </div>
    </footer>
</div>
@endsection
