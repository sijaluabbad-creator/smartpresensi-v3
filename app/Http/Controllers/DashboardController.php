<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Member;
use App\Models\SchoolClass;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $membersQuery = Member::query();
        $attendanceQuery = AttendanceRecord::query()->orderByDesc('timestamp');

        if ($user->role === 'WALI_KELAS' && $user->assigned_class_id) {
            $membersQuery->where('class_id', $user->assigned_class_id);
            $membersClone = clone $membersQuery;
            $attendanceQuery->whereIn('member_id', $membersClone->pluck('id'));
        }

        $members = $membersQuery->get();
        $attendance = $attendanceQuery->get();

        $statusCounts = $attendance->groupBy('status')->map->count()->all();

        $recent = $attendance->take(10)->values();

        $classes = SchoolClass::query()->get();
        $profile = SchoolProfile::query()->first();
        $classCount = $classes->count();
        $teacherCount = Member::query()->where('type', 'TEACHER')->count();
        $studentCount = Member::query()->where('type', 'STUDENT')->count();

        return view('dashboard', [
            'user' => $user,
            'members' => $members,
            'attendance' => $attendance,
            'statusCounts' => $statusCounts,
            'recent' => $recent,
            'classes' => $classes,
            'profile' => $profile,
            'classCount' => $classCount,
            'teacherCount' => $teacherCount,
            'studentCount' => $studentCount,
        ]);
    }

    public function backupDatabase(Request $request)
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");

        if (($config['driver'] ?? null) !== 'mysql') {
            return back()->withErrors(['backup' => 'Backup hanya tersedia untuk database MySQL.']);
        }

        $database = $config['database'] ?? null;
        if (!$database) {
            return back()->withErrors(['backup' => 'Konfigurasi database tidak ditemukan.']);
        }

        $filename = 'backup_' . $database . '_' . now()->format('Ymd_His') . '.sql';
        $path = 'backups/' . $filename;

        $process = new Process([
            'mysqldump',
            '--host=' . ($config['host'] ?? '127.0.0.1'),
            '--port=' . ($config['port'] ?? 3306),
            '--user=' . ($config['username'] ?? ''),
            '--password=' . ($config['password'] ?? ''),
            $database,
        ]);
        $process->setTimeout(120);

        try {
            $process->mustRun();
        } catch (ProcessFailedException $exception) {
            return back()->withErrors(['backup' => 'Gagal membuat backup. Pastikan mysqldump tersedia.']);
        }

        Storage::disk('local')->put($path, $process->getOutput());

        return response()->download(storage_path('app/' . $path), $filename)->deleteFileAfterSend(true);
    }

    public function restoreDatabase(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'mimes:sql', 'max:51200'],
        ]);

        $connection = config('database.default');
        $config = config("database.connections.$connection");

        if (($config['driver'] ?? null) !== 'mysql') {
            return back()->withErrors(['restore' => 'Restore hanya tersedia untuk database MySQL.']);
        }

        $database = $config['database'] ?? null;
        if (!$database) {
            return back()->withErrors(['restore' => 'Konfigurasi database tidak ditemukan.']);
        }

        $backupPath = $request->file('backup_file')->getRealPath();
        if (!$backupPath || !is_file($backupPath)) {
            return back()->withErrors(['restore' => 'File backup tidak valid.']);
        }

        $process = new Process([
            'mysql',
            '--host=' . ($config['host'] ?? '127.0.0.1'),
            '--port=' . ($config['port'] ?? 3306),
            '--user=' . ($config['username'] ?? ''),
            '--password=' . ($config['password'] ?? ''),
            $database,
        ]);
        $process->setTimeout(120);
        $process->setInput(file_get_contents($backupPath));

        try {
            $process->mustRun();
        } catch (ProcessFailedException $exception) {
            return back()->withErrors(['restore' => 'Gagal melakukan restore. Pastikan mysql client tersedia.']);
        }

        return back()->with('status', 'Restore database berhasil.');
    }
}
