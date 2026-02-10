@extends('layouts.app')

@section('content')
@php
    $className = null;
    if ($user->role === 'WALI_KELAS' && $user->assigned_class_id) {
        $className = $classes->firstWhere('id', $user->assigned_class_id)?->name;
    }

    $summary = $attendance->map(function ($record) use ($members) {
        $member = $members->firstWhere('id', $record->member_id);
        return [
            'name' => $member?->name ?? 'Unknown',
            'status' => $record->status,
            'time' => $record->timestamp->format('H:i'),
            'type' => $member?->type,
        ];
    })->values();

    $pieLabels = array_keys($statusCounts);
    $pieValues = array_values($statusCounts);
@endphp
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard {{ $user->role === 'WALI_KELAS' ? '(Wali Kelas View)' : '(Admin View)' }}
        </h1>
        <div class="flex gap-2">
            <button id="share-report" class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                Share Report
            </button>
            <button id="ai-button" class="flex items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:opacity-90">
                Ask Gemini AI
            </button>
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="ai-output" class="hidden bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-100 p-4 rounded-xl shadow-sm">
        <h3 class="text-purple-800 font-semibold mb-2">AI Attendance Insights</h3>
        <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line"></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-slate-500 text-sm">Total Records</p>
            <p class="text-2xl font-bold mt-1 text-blue-500">{{ $attendance->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-slate-500 text-sm">Present</p>
            <p class="text-2xl font-bold mt-1 text-green-500">{{ $statusCounts['Hadir'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-slate-500 text-sm">Sick/Permission</p>
            <p class="text-2xl font-bold mt-1 text-yellow-500">{{ ($statusCounts['Sakit'] ?? 0) + ($statusCounts['Izin'] ?? 0) }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
            <p class="text-slate-500 text-sm">Alpha</p>
            <p class="text-2xl font-bold mt-1 text-red-500">{{ $statusCounts['Tanpa Keterangan'] ?? 0 }}</p>
        </div>
    </div>

    @if ($user->role !== 'WALI_KELAS')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 relative overflow-hidden">
                @if($profile?->logo)
                    <img src="{{ $profile->logo }}" alt="School Logo" class="absolute right-3 top-3 w-10 h-10 object-contain opacity-70" />
                @endif
                <p class="text-slate-500 text-sm">Kelas</p>
                <p class="text-2xl font-bold mt-1 text-indigo-600">{{ $classCount }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 relative overflow-hidden">
                @if($profile?->logo)
                    <img src="{{ $profile->logo }}" alt="School Logo" class="absolute right-3 top-3 w-10 h-10 object-contain opacity-70" />
                @endif
                <p class="text-slate-500 text-sm">Guru</p>
                <p class="text-2xl font-bold mt-1 text-emerald-600">{{ $teacherCount }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 relative overflow-hidden">
                @if($profile?->logo)
                    <img src="{{ $profile->logo }}" alt="School Logo" class="absolute right-3 top-3 w-10 h-10 object-contain opacity-70" />
                @endif
                <p class="text-slate-500 text-sm">Siswa</p>
                <p class="text-2xl font-bold mt-1 text-sky-600">{{ $studentCount }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-semibold text-slate-700">Backup/Restore Database</h3>
                    <p class="text-xs text-slate-500 mt-1">Kelola cadangan data untuk keamanan sistem.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard.backup') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                        Backup
                    </a>
                    <form method="post" action="{{ route('dashboard.restore') }}" enctype="multipart/form-data" class="flex items-center gap-2">
                        @csrf
                        <input type="file" name="backup_file" accept=".sql" class="text-xs text-slate-500" />
                        <button type="submit" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-sm hover:bg-slate-200 transition">
                            Restore
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-80">
            <h3 class="font-semibold mb-4 text-slate-700">Attendance Distribution</h3>
            <canvas id="attendance-chart" class="w-full h-full"></canvas>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-80">
            <h3 class="font-semibold mb-4 text-slate-700">Recent Activity</h3>
            <div class="overflow-y-auto h-full pr-2 space-y-3">
                @forelse($recent as $record)
                    @php($member = $members->firstWhere('id', $record->member_id))
                    <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg text-sm">
                        <div>
                            <p class="font-medium text-slate-800">{{ $member?->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-slate-500">{{ $record->timestamp->format('d M Y H:i') }}</p>
                        </div>
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $record->status === 'Hadir' ? 'bg-green-100 text-green-700' :
                                ($record->status === 'Sakit' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ $record->status }}
                        </span>
                    </div>
                @empty
                    <p class="text-slate-400 text-sm">No activity yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const statusLabels = @json($pieLabels);
    const statusValues = @json($pieValues);
    const summaryData = @json($summary);
    const className = @json($className ?: 'Sekolah');

    const ctx = document.getElementById('attendance-chart');
    if (ctx) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: ['#0088FE', '#00C49F', '#FFBB28', '#FF8042', '#8884d8'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            }
        });
    }

    document.getElementById('share-report')?.addEventListener('click', () => {
        const statusCounts = {
            hadir: {{ $statusCounts['Hadir'] ?? 0 }},
            sakit: {{ $statusCounts['Sakit'] ?? 0 }},
            izin: {{ $statusCounts['Izin'] ?? 0 }},
            alpha: {{ $statusCounts['Tanpa Keterangan'] ?? 0 }},
            terlambat: {{ $statusCounts['Terlambat'] ?? 0 }},
        };
        const date = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        const message = `Laporan Absensi ${className}\n${date}\n\nStatistik Kehadiran:\nHadir: ${statusCounts.hadir}\nSakit: ${statusCounts.sakit}\nIzin: ${statusCounts.izin}\nAlpha: ${statusCounts.alpha}\nTerlambat: ${statusCounts.terlambat}\n\nDikirim melalui SmartPresensi System`;
        window.open(`https://wa.me/?text=${encodeURIComponent(message)}`, '_blank');
    });

    document.getElementById('ai-button')?.addEventListener('click', async () => {
        const output = document.getElementById('ai-output');
        if (!output) return;
        output.classList.remove('hidden');
        output.querySelector('p').textContent = 'Loading AI insights...';

        const response = await fetch('{{ route('ai.attendance') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                summary: summaryData,
                class_name: className,
            }),
        });

        const result = await response.json();
        output.querySelector('p').textContent = result.message || 'No insights generated.';
    });
</script>
@endpush
