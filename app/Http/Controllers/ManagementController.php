<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SchoolClass;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ManagementController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::query()->get();
        $members = Member::query()->get();
        $profile = SchoolProfile::query()->first();

        return view('management.index', [
            'classes' => $classes,
            'members' => $members,
            'teacherRoles' => config('smartpresensi.teacher_roles'),
            'profile' => $profile,
        ]);
    }

    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'academic_year' => ['required', 'string'],
        ]);

        SchoolClass::create($data);

        return back();
    }

    public function updateClass(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'academic_year' => ['required', 'string'],
        ]);

        SchoolClass::query()->where('id', $data['class_id'])->update([
            'name' => $data['name'],
            'academic_year' => $data['academic_year'],
        ]);

        return back();
    }

    public function deleteClass(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'integer'],
        ]);

        $hasStudents = Member::query()
            ->where('type', 'STUDENT')
            ->where('class_id', $data['class_id'])
            ->exists();

        if ($hasStudents) {
            return back()->withErrors(['class' => 'Cannot delete class with assigned students.']);
        }

        SchoolClass::query()->where('id', $data['class_id'])->delete();

        return back();
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'rfid_code' => ['nullable', 'string', 'unique:members,rfid_code'],
            'nisn' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'gender' => ['required', 'in:L,P'],
            'class_id' => ['required', 'integer'],
            'photo' => ['nullable', 'file', 'image', 'max:512'],
        ]);

        $rfidCode = $data['rfid_code'] ?? Str::random(6);

        $photoData = null;
        if ($request->hasFile('photo')) {
            $photoData = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . base64_encode(file_get_contents($request->file('photo')->getRealPath()));
        }

        Member::create([
            'name' => $data['name'],
            'type' => 'STUDENT',
            'rfid_code' => $rfidCode,
            'qr_code' => 'S-' . $rfidCode,
            'phone' => $data['phone'] ?? null,
            'class_id' => $data['class_id'],
            'gender' => $data['gender'],
            'nisn' => $data['nisn'] ?? null,
            'photo' => $photoData,
        ]);

        return back()->with('activeTab', 'students');
    }

    public function updateStudent(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'rfid_code' => ['nullable', 'string', Rule::unique('members', 'rfid_code')->ignore($request->input('student_id'))],
            'nisn' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'gender' => ['required', 'in:L,P'],
            'class_id' => ['required', 'integer'],
            'photo' => ['nullable', 'file', 'image', 'max:512'],
        ]);

        $student = Member::query()->where('id', $data['student_id'])->where('type', 'STUDENT')->firstOrFail();

        $photoData = $student->photo;
        if ($request->hasFile('photo')) {
            $photoData = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . base64_encode(file_get_contents($request->file('photo')->getRealPath()));
        }

        $rfidCode = $data['rfid_code'] ?: $student->rfid_code;
        $qrCode = $student->qr_code;
        if ($rfidCode !== $student->rfid_code) {
            $qrCode = 'S-' . $rfidCode;
        }

        $student->update([
            'name' => $data['name'],
            'rfid_code' => $rfidCode,
            'qr_code' => $qrCode,
            'phone' => $data['phone'] ?? null,
            'class_id' => $data['class_id'],
            'gender' => $data['gender'],
            'nisn' => $data['nisn'] ?? null,
            'photo' => $photoData,
        ]);

        return back()->with('activeTab', 'students');
    }

    public function storeTeacher(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'rfid_code' => ['nullable', 'string', 'unique:members,rfid_code'],
            'nip_nuptk' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'gender' => ['required', 'in:L,P'],
            'teacher_role' => ['nullable', 'string'],
            'class_id' => ['nullable', 'integer'],
            'photo' => ['nullable', 'file', 'image', 'max:512'],
        ]);

        $rfidCode = $data['rfid_code'] ?? Str::random(6);

        $photoData = null;
        if ($request->hasFile('photo')) {
            $photoData = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . base64_encode(file_get_contents($request->file('photo')->getRealPath()));
        }

        Member::create([
            'name' => $data['name'],
            'type' => 'TEACHER',
            'rfid_code' => $rfidCode,
            'qr_code' => 'T-' . $rfidCode,
            'phone' => $data['phone'] ?? null,
            'class_id' => $data['class_id'] ?? null,
            'gender' => $data['gender'],
            'teacher_role' => $data['teacher_role'] ?? 'Guru Mata Pelajaran',
            'nip_nuptk' => $data['nip_nuptk'] ?? null,
            'photo' => $photoData,
        ]);

        return back()->with('activeTab', 'teachers');
    }

    public function updateTeacher(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'rfid_code' => ['nullable', 'string', Rule::unique('members', 'rfid_code')->ignore($request->input('teacher_id'))],
            'nip_nuptk' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'gender' => ['required', 'in:L,P'],
            'teacher_role' => ['nullable', 'string'],
            'class_id' => ['nullable', 'integer'],
            'photo' => ['nullable', 'file', 'image', 'max:512'],
        ]);

        $teacher = Member::query()->where('id', $data['teacher_id'])->where('type', 'TEACHER')->firstOrFail();

        $photoData = $teacher->photo;
        if ($request->hasFile('photo')) {
            $photoData = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . base64_encode(file_get_contents($request->file('photo')->getRealPath()));
        }

        $rfidCode = $data['rfid_code'] ?: $teacher->rfid_code;
        $qrCode = $teacher->qr_code;
        if ($rfidCode !== $teacher->rfid_code) {
            $qrCode = 'T-' . $rfidCode;
        }

        $teacher->update([
            'name' => $data['name'],
            'rfid_code' => $rfidCode,
            'qr_code' => $qrCode,
            'phone' => $data['phone'] ?? null,
            'class_id' => $data['class_id'] ?? null,
            'gender' => $data['gender'],
            'teacher_role' => $data['teacher_role'] ?? 'Guru Mata Pelajaran',
            'nip_nuptk' => $data['nip_nuptk'] ?? null,
            'photo' => $photoData,
        ]);

        return back()->with('activeTab', 'teachers');
    }

    public function deleteMember(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'integer'],
        ]);

        Member::query()->where('id', $data['member_id'])->delete();

        return back();
    }

    public function exportStudents()
    {
        $students = Member::query()->where('type', 'STUDENT')->get();
        $classes = SchoolClass::query()->get()->keyBy('id');

        return $this->exportXlsx('Students_Data.xlsx', $students->map(function ($student) use ($classes) {
            $className = $classes->get($student->class_id)?->name;
            return [
                'Name' => $student->name,
                'RFID/ID' => $student->rfid_code,
                'NISN' => $student->nisn,
                'Gender' => $student->gender,
                'WhatsApp' => $student->phone,
                'Class Name' => $className,
            ];
        })->all());
    }

    public function exportTeachers()
    {
        $teachers = Member::query()->where('type', 'TEACHER')->get();
        $classes = SchoolClass::query()->get()->keyBy('id');

        return $this->exportXlsx('Teachers_Data.xlsx', $teachers->map(function ($teacher) use ($classes) {
            $className = $classes->get($teacher->class_id)?->name;
            return [
                'Name' => $teacher->name,
                'RFID/ID' => $teacher->rfid_code,
                'Gender' => $teacher->gender,
                'Position' => $teacher->teacher_role,
                'WhatsApp' => $teacher->phone,
                'Class Name' => $className,
            ];
        })->all());
    }

    public function importStudents(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        $this->importSpreadsheet($request->file('file')->getRealPath(), function (array $row) {
            $class = SchoolClass::query()->where('name', $row['Class Name'] ?? '')->first();
            if (!$class || empty($row['Name'])) {
                return;
            }

            $rfid = $row['RFID/ID'] ?? Str::random(6);
            $gender = $row['Gender (L/P)'] ?? $row['Gender'] ?? 'L';

            Member::create([
                'name' => $row['Name'],
                'type' => 'STUDENT',
                'rfid_code' => $rfid,
                'qr_code' => 'S-' . $rfid,
                'phone' => $row['WhatsApp'] ?? null,
                'class_id' => $class->id,
                'gender' => strtoupper($gender),
                'nisn' => $row['NISN'] ?? null,
            ]);
        });

        return back();
    }

    public function importTeachers(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        $this->importSpreadsheet($request->file('file')->getRealPath(), function (array $row) {
            $class = SchoolClass::query()->where('name', $row['Class Name'] ?? '')->first();
            $rfid = $row['RFID/ID'] ?? Str::random(6);
            $gender = $row['Gender (L/P)'] ?? $row['Gender'] ?? 'L';

            Member::create([
                'name' => $row['Name'] ?? 'Unknown',
                'type' => 'TEACHER',
                'rfid_code' => $rfid,
                'qr_code' => 'T-' . $rfid,
                'phone' => $row['WhatsApp'] ?? null,
                'class_id' => $class?->id,
                'gender' => strtoupper($gender),
                'teacher_role' => $row['Position'] ?? 'Guru Mata Pelajaran',
            ]);
        });

        return back();
    }

    private function exportXlsx(string $filename, array $rows)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        if (!empty($rows)) {
            $sheet->fromArray(array_keys($rows[0]), null, 'A1');
            $rowIndex = 2;
            foreach ($rows as $row) {
                $sheet->fromArray(array_values($row), null, 'A' . $rowIndex);
                $rowIndex++;
            }
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    private function importSpreadsheet(string $path, callable $callback): void
    {
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $headers = [];
        foreach ($rows as $rowIndex => $row) {
            if ($rowIndex === 1) {
                foreach ($row as $value) {
                    $headers[] = $value;
                }
                continue;
            }

            $data = [];
            foreach ($headers as $index => $header) {
                if (!$header) {
                    continue;
                }
                $column = chr(ord('A') + $index);
                $data[$header] = $row[$column] ?? null;
            }
            $callback($data);
        }
    }
}
