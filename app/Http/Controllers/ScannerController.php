<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Member;
use App\Models\SchoolProfile;
use App\Models\WhatsappConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScannerController extends Controller
{
    public function index()
    {
        $config = WhatsappConfig::query()->first();
        $profile = SchoolProfile::query()->first();

        return view('scanner', [
            'config' => $config,
            'profile' => $profile,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
            'method' => ['required', 'in:QR,RFID'],
            'scan_type' => ['nullable', 'in:MASUK,PULANG'],
        ]);

        $member = Member::query()
            ->when($data['method'] === 'QR', fn ($q) => $q->where('qr_code', $data['code']))
            ->when($data['method'] === 'RFID', fn ($q) => $q->where('rfid_code', $data['code']))
            ->first();

        if (!$member) {
            return response()->json([
                'ok' => false,
                'message' => 'Data not found.',
            ], 404);
        }

        $scanType = $data['scan_type'] ?? null;
        if (!$scanType) {
            $latestRecord = AttendanceRecord::query()
                ->where('member_id', $member->id)
                ->whereDate('timestamp', now()->toDateString())
                ->orderByDesc('timestamp')
                ->first();

            if ($latestRecord && $latestRecord->scan_type === 'PULANG') {
                $scanType = 'PULANG';
            } elseif ($latestRecord && $latestRecord->scan_type === 'MASUK') {
                $scanType = 'PULANG';
            } else {
                $scanType = 'MASUK';
            }
        }

        $record = AttendanceRecord::create([
            'member_id' => $member->id,
            'timestamp' => now(),
            'status' => 'Hadir',
            'method' => $data['method'],
            'scan_type' => $scanType,
        ]);

        $config = WhatsappConfig::query()->first();
        $profile = SchoolProfile::query()->first();

        if ($config && $config->is_active && $config->api_key && $member->phone) {
            $this->sendWhatsappNotification($config->api_key, $member->phone, $member->name, $profile?->name, $scanType);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Attendance recorded.',
            'member' => [
                'name' => $member->name,
                'phone' => $member->phone,
            ],
            'scan_type' => $scanType,
            'record_id' => $record->id,
        ]);
    }

    private function sendWhatsappNotification(string $apiKey, string $target, string $name, ?string $schoolName, string $scanType): void
    {
        $time = now()->format('H:i');
        $message = "*Info Presensi " . ($schoolName ?: 'Sekolah') . "*\n\n"
            . "Assalamu'alaikum,\n\n"
            . "Diberitahukan bahwa:\n"
            . "Nama: *{$name}*\n"
            . "Waktu: {$time}\n"
            . "Status: *HADIR ({$scanType})*\n\n"
            . "Terima kasih.";

        Http::withHeaders([
            'Authorization' => $apiKey,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);
    }
}
