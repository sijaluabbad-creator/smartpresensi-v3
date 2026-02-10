@extends('layouts.app')

@section('content')
@php
    $tabs = [
        'records' => 'Harian',
        'report' => 'Rekap Bulanan',
        'holidays' => 'Hari Libur',
    ];
@endphp
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
            <span class="font-bold">A</span>
        </div>
        <h1 class="text-xl font-bold text-slate-800">Manajemen Absen</h1>
    </div>

    <div class="flex border-b mb-6 overflow-x-auto">
        @foreach($tabs as $key => $label)
            <a href="{{ route('attendance', ['tab' => $key]) }}" class="px-4 py-2 font-medium flex items-center gap-2 {{ $tab === $key ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($tab === 'records')
        <div class="space-y-6">
            <form method="get" action="{{ route('attendance') }}" class="bg-slate-50 p-4 rounded-lg border border-slate-200 flex flex-col md:flex-row gap-4 items-end md:items-center justify-between">
                <input type="hidden" name="tab" value="records" />
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="date" value="{{ $date }}" class="p-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tipe</label>
                        <select name="type" class="p-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm">
                            <option value="STUDENT" {{ $type === 'STUDENT' ? 'selected' : '' }}>Siswa</option>
                            <option value="TEACHER" {{ $type === 'TEACHER' ? 'selected' : '' }}>Guru / Staff</option>
                        </select>
                    </div>
                    @if($type === 'STUDENT')
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Kelas</label>
                            @php($classDisabled = auth()->user()?->role === 'WALI_KELAS')
                            <select name="class_id" class="p-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm min-w-[120px] {{ $classDisabled ? 'bg-slate-100' : '' }}" {{ $classDisabled ? 'disabled' : '' }}>
                                <option value="all">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ (string)$classId === (string)$class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full">Hadir: {{ $stats['Hadir'] }}</span>
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">S/I: {{ $stats['Sakit'] + $stats['Izin'] }}</span>
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full">Alpha: {{ $stats['Tanpa Keterangan'] }}</span>
                </div>
            </form>

            <div class="overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-500 uppercase">
                        <tr>
                            <th class="p-3">Nama Lengkap</th>
                            <th class="p-3">{{ $type === 'STUDENT' ? 'Kelas' : 'Jabatan' }}</th>
                            <th class="p-3">Waktu Scan</th>
                            <th class="p-3">Metode</th>
                            <th class="p-3">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($combined as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3">
                                    <div class="font-medium text-slate-800">{{ $item['member']->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item['member']->type === 'STUDENT' ? $item['member']->nisn : $item['member']->rfid_code }}</div>
                                </td>
                                <td class="p-3 text-slate-600">
                                    {{ $item['member']->type === 'STUDENT'
                                        ? ($classes->firstWhere('id', $item['member']->class_id)?->name ?? 'N/A')
                                        : ($item['member']->teacher_role ?? 'Guru') }}
                                </td>
                                <td class="p-3 text-slate-600 font-mono">
                                    {{ $item['record'] ? $item['record']->timestamp->format('H:i') : '-' }}
                                </td>
                                <td class="p-3">
                                    @if($item['record'])
                                        <span class="text-xs font-mono bg-slate-100 px-2 py-1 rounded border">{{ $item['record']->method }}</span>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum Scan</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <form method="post" action="{{ route('attendance.status') }}">
                                        @csrf
                                        <input type="hidden" name="member_id" value="{{ $item['member']->id }}" />
                                        <input type="hidden" name="date" value="{{ $date }}" />
                                        <select name="status" onchange="this.form.submit()" class="border rounded p-1.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none font-medium">
                                            @foreach(config('smartpresensi.attendance_statuses') as $status)
                                                <option value="{{ $status }}" {{ $item['status'] === $status ? 'selected' : '' }}>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-400">Tidak ada data anggota untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($tab === 'report')
        <div class="space-y-6">
            <form method="get" action="{{ route('attendance') }}" class="bg-slate-50 p-4 rounded-lg border border-slate-200 flex flex-col md:flex-row gap-4 items-end">
                <input type="hidden" name="tab" value="report" />
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Bulan</label>
                    <input type="month" name="month" value="{{ $month }}" class="p-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Kelas</label>
                    <select name="class_id" class="p-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm min-w-[120px]">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ (string)$reportClassId === (string)$class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Filter</button>
                @if($reportClassId)
                    <a href="{{ route('attendance.export', ['class_id' => $reportClassId, 'month' => $month]) }}" class="text-emerald-600 font-medium">Export</a>
                @endif
            </form>

            <div class="overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase">
                        <tr>
                            <th class="p-3 text-center">No</th>
                            <th class="p-3">Nama Siswa</th>
                            <th class="p-3">NISN</th>
                            <th class="p-3 text-center">H</th>
                            <th class="p-3 text-center">S</th>
                            <th class="p-3 text-center">I</th>
                            <th class="p-3 text-center">A</th>
                            <th class="p-3 text-center">T</th>
                            <th class="p-3 text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($reportData as $index => $item)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3 text-center text-slate-500">{{ $index + 1 }}</td>
                                <td class="p-3 font-medium text-slate-800">{{ $item['member']->name }}</td>
                                <td class="p-3 text-slate-500 font-mono text-xs">{{ $item['member']->nisn ?? '-' }}</td>
                                <td class="p-3 text-center text-green-600">{{ $item['stats']['H'] }}</td>
                                <td class="p-3 text-center text-yellow-600">{{ $item['stats']['S'] }}</td>
                                <td class="p-3 text-center text-blue-600">{{ $item['stats']['I'] }}</td>
                                <td class="p-3 text-center text-red-600">{{ $item['stats']['A'] }}</td>
                                <td class="p-3 text-center text-orange-600">{{ $item['stats']['T'] }}</td>
                                <td class="p-3 text-center font-bold text-indigo-600">{{ $item['percentage'] }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-8 text-center text-slate-400">No data for this month.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($tab === 'holidays')
        <div class="space-y-6">
            <form method="post" action="{{ route('attendance.holidays.add') }}" class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                @csrf
                <h3 class="text-md font-semibold mb-4 text-slate-700">Tambah Hari Libur</h3>
                <div class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="date" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" />
                    </div>
                    <div class="flex-[2] w-full">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Keterangan</label>
                        <input type="text" name="description" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Libur Hari Raya" />
                    </div>
                    <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition text-sm h-[38px]">Simpan</button>
                </div>
            </form>

            <div class="overflow-hidden rounded-lg border border-slate-200">
                <table class="w-full text-left border-collapse text-sm bg-white">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Keterangan</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($holidays as $holiday)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3 font-mono text-slate-700">{{ $holiday->date->format('d M Y') }}</td>
                                <td class="p-3 font-medium text-slate-800">{{ $holiday->description }}</td>
                                <td class="p-3 text-right">
                                    <form method="post" action="{{ route('attendance.holidays.delete') }}">
                                        @csrf
                                        <input type="hidden" name="holiday_id" value="{{ $holiday->id }}" />
                                        <button class="text-red-600 hover:text-red-800 px-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-slate-400">Belum ada data hari libur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
