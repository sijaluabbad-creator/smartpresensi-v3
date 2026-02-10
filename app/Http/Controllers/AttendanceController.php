<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Holiday;
use App\Models\Member;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->string('tab')->toString() ?: 'records';
        $date = $request->string('date')->toString() ?: now()->toDateString();
        $type = $request->string('type')->toString() ?: 'STUDENT';
        $classId = $request->string('class_id')->toString() ?: 'all';
        $month = $request->string('month')->toString() ?: now()->format('Y-m');

        $user = $request->user();

        if ($user->role === 'WALI_KELAS' && $user->assigned_class_id) {
            $classId = $user->assigned_class_id;
        }

        $classes = SchoolClass::query()->get();

        $membersQuery = Member::query()->where('type', $type);
        if ($type === 'STUDENT' && $classId !== 'all') {
            $membersQuery->where('class_id', $classId);
        }
        $members = $membersQuery->get();

        $attendanceForDate = AttendanceRecord::query()
            ->whereDate('timestamp', $date)
            ->get()
            ->keyBy('member_id');

        $combined = $members->map(function ($member) use ($attendanceForDate) {
            $record = $attendanceForDate->get($member->id);
            return [
                'member' => $member,
                'record' => $record,
                'status' => $record?->status ?? 'Tanpa Keterangan',
            ];
        });

        $stats = [
            'Hadir' => $combined->where('status', 'Hadir')->count(),
            'Sakit' => $combined->where('status', 'Sakit')->count(),
            'Izin' => $combined->where('status', 'Izin')->count(),
            'Tanpa Keterangan' => $combined->where('status', 'Tanpa Keterangan')->count(),
            'Terlambat' => $combined->where('status', 'Terlambat')->count(),
        ];

        $reportClassId = $classId !== 'all' ? $classId : ($classes->first()?->id);
        $reportData = $this->buildMonthlyReport($reportClassId, $month);

        $holidays = Holiday::query()->orderByDesc('date')->get();

        return view('attendance.index', [
            'tab' => $tab,
            'date' => $date,
            'type' => $type,
            'classId' => $classId,
            'month' => $month,
            'classes' => $classes,
            'combined' => $combined,
            'stats' => $stats,
            'reportClassId' => $reportClassId,
            'reportData' => $reportData,
            'holidays' => $holidays,
        ]);
    }

    public function updateStatus(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'status' => ['required', 'string'],
        ]);

        $record = AttendanceRecord::query()
            ->where('member_id', $data['member_id'])
            ->whereDate('timestamp', $data['date'])
            ->first();

        if ($record) {
            $record->update(['status' => $data['status']]);
        } else {
            AttendanceRecord::create([
                'member_id' => $data['member_id'],
                'timestamp' => $data['date'] . ' ' . now()->format('H:i:s'),
                'status' => $data['status'],
                'method' => 'MANUAL',
                'verified_by_user_id' => $request->user()?->id,
            ]);
        }

        return back();
    }

    public function addHoliday(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'description' => ['required', 'string'],
        ]);

        Holiday::create($data);

        return back();
    }

    public function deleteHoliday(Request $request)
    {
        $data = $request->validate([
            'holiday_id' => ['required', 'integer'],
        ]);

        Holiday::query()->where('id', $data['holiday_id'])->delete();

        return back();
    }

    public function exportMonthlyReport(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'integer'],
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $report = $this->buildMonthlyReport($data['class_id'], $data['month']);
        $className = SchoolClass::query()->find($data['class_id'])?->name ?? 'class';

        $filename = 'Rekap_Absensi_' . str_replace(' ', '_', $className) . '_' . $data['month'] . '.xlsx';

        $monthStart = Carbon::createFromFormat('Y-m', $data['month'])->startOfMonth();
        $daysInMonth = $monthStart->daysInMonth;
        $dayHeaders = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dayHeaders[] = (string) $day;
        }

        $headers = [
            'No',
            'Nama Siswa',
            'NISN',
            ...$dayHeaders,
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Terlambat',
            'Persentase',
            'Total Hari Efektif',
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($headers, null, 'A1');

        $rowIndex = 2;
        foreach ($report as $index => $item) {
            $dailyValues = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dateKey = $monthStart->copy()->day($day)->toDateString();
                $dailyValues[] = $item['daily'][$dateKey] ?? '-';
            }

            $sheet->fromArray([
                $index + 1,
                $item['member']->name,
                $item['member']->nisn,
                ...$dailyValues,
                $item['stats']['H'],
                $item['stats']['S'],
                $item['stats']['I'],
                $item['stats']['A'],
                $item['stats']['T'],
                $item['percentage'] . '%',
                $item['total_days'],
            ], null, 'A' . $rowIndex);
            $rowIndex++;
        }

        $firstDayColumn = 4;
        $lastDataRow = $rowIndex - 1;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $monthStart->copy()->day($day);
            if ($date->dayOfWeek !== Carbon::SUNDAY) {
                continue;
            }
            $columnIndex = $firstDayColumn + ($day - 1);
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
            $range = $columnLetter . '1:' . $columnLetter . $lastDataRow;
            $sheet->getStyle($range)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => 'FFC7CE'],
                ],
                'font' => [
                    'color' => ['rgb' => '9C0006'],
                ],
            ]);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    private function buildMonthlyReport(?int $classId, string $month): array
    {
        if (!$classId) {
            return [];
        }

        $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $daysInMonth = $monthStart->daysInMonth;
        $statusMap = [
            'Hadir' => 'H',
            'Sakit' => 'S',
            'Izin' => 'I',
            'Tanpa Keterangan' => 'A',
            'Terlambat' => 'T',
        ];

        $members = Member::query()
            ->where('type', 'STUDENT')
            ->where('class_id', $classId)
            ->get();

        return $members->map(function ($member) use ($monthStart, $monthEnd, $daysInMonth, $statusMap) {
            $records = AttendanceRecord::query()
                ->where('member_id', $member->id)
                ->whereBetween('timestamp', [
                    $monthStart->copy()->startOfDay(),
                    $monthEnd->copy()->endOfDay(),
                ])
                ->get();

            $recordsByDate = $records
                ->filter(fn ($record) => $record->timestamp->dayOfWeek !== Carbon::SUNDAY)
                ->groupBy(fn ($record) => $record->timestamp->toDateString());
            $daily = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = $monthStart->copy()->day($day);
                $dateKey = $date->toDateString();
                if ($date->dayOfWeek === Carbon::SUNDAY) {
                    $daily[$dateKey] = 'Libur';
                    continue;
                }
                $recordForDay = $recordsByDate->get($dateKey)?->sortByDesc('timestamp')->first();
                $daily[$dateKey] = $recordForDay ? ($statusMap[$recordForDay->status] ?? '-') : '-';
            }

            $recordsForStats = $records->filter(fn ($record) => $record->timestamp->dayOfWeek !== Carbon::SUNDAY);
            $stats = [
                'H' => $recordsForStats->where('status', 'Hadir')->count(),
                'S' => $recordsForStats->where('status', 'Sakit')->count(),
                'I' => $recordsForStats->where('status', 'Izin')->count(),
                'A' => $recordsForStats->where('status', 'Tanpa Keterangan')->count(),
                'T' => $recordsForStats->where('status', 'Terlambat')->count(),
            ];

            $total = array_sum($stats);
            $present = $stats['H'] + $stats['T'];
            $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;

            return [
                'member' => $member,
                'stats' => $stats,
                'daily' => $daily,
                'percentage' => $percentage,
                'total_days' => $total,
            ];
        })->all();
    }

    private function dayShortName(Carbon $date): string
    {
        return match ($date->dayOfWeek) {
            Carbon::MONDAY => 'Sen',
            Carbon::TUESDAY => 'Sel',
            Carbon::WEDNESDAY => 'Rab',
            Carbon::THURSDAY => 'Kam',
            Carbon::FRIDAY => 'Jum',
            Carbon::SATURDAY => 'Sab',
            default => 'Min',
        };
    }
}
