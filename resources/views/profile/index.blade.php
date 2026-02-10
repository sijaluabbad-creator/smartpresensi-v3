@extends('layouts.app')

@section('content')
@php($profile = $profile)
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8 max-w-5xl mx-auto">
    <div class="flex justify-between items-start mb-8 border-b pb-6">
        <div class="flex items-center gap-6">
            <div class="relative">
                <div class="w-24 h-24 rounded-xl shadow-lg flex items-center justify-center overflow-hidden border-2 border-indigo-400 bg-indigo-50">
                    @if($profile?->logo)
                        <img src="{{ $profile->logo }}" alt="School Logo" class="w-full h-full object-contain bg-white" />
                    @else
                        <span class="text-indigo-700 font-bold">SP</span>
                    @endif
                </div>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $profile?->name ?? 'Profil Sekolah' }}</h1>
                <p class="text-slate-500 font-mono text-sm mt-1">NPSN: {{ $profile?->npsn ?? '-' }}</p>
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                <h3 class="font-semibold text-slate-700 mb-4 border-b pb-2 border-slate-200">Identitas Sekolah</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Nama Sekolah</label>
                        <input name="name" class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->name }}" />
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">NPSN</label>
                        <input name="npsn" class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->npsn }}" />
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="w-full mt-1" />
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                <h3 class="font-semibold text-slate-700 mb-4 border-b pb-2 border-slate-200">Kontak & Alamat</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Alamat</label>
                        <textarea name="address" rows="3" class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none">{{ $profile?->address }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Telepon</label>
                        <input name="phone" class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->phone }}" />
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Email</label>
                        <input name="email" class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->email }}" />
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 uppercase">Website</label>
                        <input name="website" class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->website }}" />
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-indigo-100 rounded-xl p-6 relative overflow-hidden">
                <h3 class="font-semibold text-slate-700 mb-4">Kepala Sekolah</h3>
                <input name="principal" class="w-full text-lg font-bold p-2 border rounded focus:ring-2 focus:ring-indigo-500 outline-none" value="{{ $profile?->principal }}" />
                <p class="text-slate-500 text-sm mt-1">Penanggung jawab utama</p>
            </div>

            <div>
                <h3 class="font-semibold text-slate-700 mb-2">Visi</h3>
                <textarea name="vision" class="w-full p-4 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none min-h-[100px]">{{ $profile?->vision }}</textarea>
            </div>

            <div>
                <h3 class="font-semibold text-slate-700 mb-2">Misi</h3>
                <textarea name="mission" class="w-full p-4 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none min-h-[150px]">{{ $profile?->mission }}</textarea>
            </div>

            <div class="flex justify-end">
                @if(auth()->user()?->role === 'SUPERADMIN')
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg shadow-md transition">Save Changes</button>
                @else
                    <span class="text-xs text-slate-400">Only Super Admin can edit the profile.</span>
                @endif
            </div>
        </div>
    </form>
</div>
@endsection
