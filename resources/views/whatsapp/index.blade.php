@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <div class="bg-green-100 p-2 rounded-lg text-green-600">
            <span class="font-bold">WA</span>
        </div>
        <h1 class="text-xl font-bold text-slate-800">WhatsApp Settings</h1>
    </div>

    <form method="post" action="{{ route('whatsapp.update') }}" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        @csrf
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">API Token</label>
                <input type="password" name="api_key" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none font-mono" placeholder="Paste your Fonnte token..." value="{{ $config?->api_key }}" />
                <p class="text-xs text-slate-500 mt-2">Token dapat ditemukan di dashboard Fonnte.</p>
            </div>

            <div class="flex items-center gap-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" class="h-4 w-4" {{ $config?->is_active ? 'checked' : '' }} />
                    <span class="text-sm font-medium text-slate-700">Aktifkan Notifikasi WhatsApp Otomatis</span>
                </label>
            </div>

            <div class="border-t pt-6 flex justify-end">
                <button class="flex items-center gap-2 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition shadow">
                    Simpan Konfigurasi
                </button>
            </div>
        </div>
    </form>

    <form method="post" action="{{ route('whatsapp.test') }}" class="bg-slate-50 p-6 rounded-xl border border-slate-200 mt-6">
        @csrf
        <h3 class="text-md font-semibold mb-4 text-slate-700">Test Connection</h3>
        <div class="flex gap-3">
            <input name="target" class="flex-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="08123456789 (Target Number)" />
            <button class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                Kirim Pesan Test
            </button>
        </div>
        <p class="text-xs text-slate-500 mt-2">Pastikan nomor menggunakan format 08xx atau 628xx.</p>
    </form>
</div>
@endsection
