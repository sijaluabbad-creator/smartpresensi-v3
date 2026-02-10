@extends('layouts.app')

@section('content')
@php
    $students = $members->where('type', 'STUDENT');
    $teachers = $members->where('type', 'TEACHER');
    $activeTab = session('activeTab') ?? old('active_tab') ?? 'classes';
    $schoolName = $profile?->name ?? 'Nama Sekolah';
    $schoolAddress = $profile?->address ?? 'Alamat Sekolah';
    $studentsByClass = $students->groupBy('class_id')->map(function ($group) {
        return $group->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'qr_code' => $student->qr_code,
                'rfid_code' => $student->rfid_code,
                'nisn' => $student->nisn,
            ];
        })->values();
    })->toArray();
    $studentsList = $students->map(function ($student) {
        return [
            'id' => $student->id,
            'name' => $student->name,
            'qr_code' => $student->qr_code,
            'rfid_code' => $student->rfid_code,
            'nisn' => $student->nisn,
            'class_id' => $student->class_id,
        ];
    })->values()->toArray();
    $teachersList = $teachers->map(function ($teacher) {
        return [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'qr_code' => $teacher->qr_code,
            'rfid_code' => $teacher->rfid_code,
            'teacher_role' => $teacher->teacher_role,
        ];
    })->values()->toArray();
@endphp
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
            <span class="font-bold">MD</span>
        </div>
        <h1 class="text-xl font-bold text-slate-800">Master Data Management</h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="font-semibold mb-2">Please review the highlighted fields.</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex border-b mb-6 overflow-x-auto">
        <button data-tab="classes" class="tab-btn px-6 py-2 font-medium flex items-center gap-2 {{ $activeTab === 'classes' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500 hover:text-indigo-400' }}">Kelas</button>
        <button data-tab="students" class="tab-btn px-6 py-2 font-medium flex items-center gap-2 {{ $activeTab === 'students' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500 hover:text-indigo-400' }}">Siswa</button>
        <button data-tab="teachers" class="tab-btn px-6 py-2 font-medium flex items-center gap-2 {{ $activeTab === 'teachers' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-500 hover:text-indigo-400' }}">Guru & Staff</button>
    </div>

    <div id="tab-classes" class="tab-panel space-y-6 {{ $activeTab === 'classes' ? '' : 'hidden' }}">
        <form id="class-form" method="post" action="{{ route('management.classes.store') }}" class="p-4 rounded-lg border bg-slate-50 border-slate-200">
            @csrf
            <input type="hidden" name="active_tab" value="classes" />
            <input type="hidden" name="class_id" id="class-id" />
            <h3 id="class-form-title" class="text-md font-semibold mb-4 text-slate-700">Add New Class</h3>
            <div class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Class Name</label>
                    <input name="name" id="class-name" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 10 RPL 1" />
                </div>
                <div class="flex-1 w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Academic Year</label>
                    <input name="academic_year" id="class-year" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 2024/2025" value="2025/2026" />
                </div>
                <div class="flex items-center gap-2">
                    <button id="class-cancel" type="button" class="hidden bg-slate-200 text-slate-700 p-2 rounded hover:bg-slate-300 text-sm h-[38px] transition">
                        Cancel
                    </button>
                    <button id="class-submit" class="bg-indigo-600 hover:bg-indigo-700 text-white p-2 px-4 rounded flex items-center gap-2 text-sm h-[38px] transition">
                        Add Class
                    </button>
                </div>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="p-3">Class Name</th>
                        <th class="p-3">Academic Year</th>
                        <th class="p-3">Siswa</th>
                        <th class="p-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($classes as $class)
                        @php($studentCount = $students->where('class_id', $class->id)->count())
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-medium text-indigo-700">{{ $class->name }}</td>
                            <td class="p-3 text-slate-600">{{ $class->academic_year }}</td>
                            <td class="p-3">
                                <span class="bg-slate-100 px-2 py-1 rounded text-xs font-semibold">{{ $studentCount }} Siswa</span>
                            </td>
                            <td class="p-3 text-right">
                                <button
                                    type="button"
                                    class="text-orange-600 hover:text-orange-800 p-1"
                                    data-edit-class="{{ $class->id }}"
                                    data-edit-name="{{ $class->name }}"
                                    data-edit-year="{{ $class->academic_year }}"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="text-indigo-600 hover:text-indigo-800 p-1"
                                    data-barcode-class="{{ $class->id }}"
                                    data-barcode-name="{{ $class->name }}"
                                >
                                    Generate Barcode
                                </button>
                                <form method="post" action="{{ route('management.classes.delete') }}">
                                    @csrf
                                    <input type="hidden" name="class_id" value="{{ $class->id }}" />
                                    <button class="text-red-600 hover:text-red-800 p-1">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="barcode-panel" class="hidden rounded-lg border border-slate-200 bg-white p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Barcode Absen Siswa</h3>
                    <p id="barcode-class-name" class="text-sm text-slate-500"></p>
                </div>
                <div class="flex items-center gap-2">
                    <button id="barcode-print" type="button" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">Print</button>
                    <button id="barcode-close" type="button" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-sm hover:bg-slate-200 transition">Close</button>
                </div>
            </div>
            <div id="barcode-list" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
    </div>

    <div id="tab-students" class="tab-panel space-y-6 {{ $activeTab === 'students' ? '' : 'hidden' }}">
        <form id="student-form" method="post" action="{{ route('management.students.store') }}" enctype="multipart/form-data" class="bg-slate-50 p-6 rounded-xl border border-slate-200 mb-8">
            @csrf
            <input type="hidden" name="active_tab" value="students" />
            <input type="hidden" name="student_id" id="student-id" />
            <h3 id="student-form-title" class="text-md font-semibold mb-4 text-slate-700">Tambah Siswa Baru</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-1 flex flex-col items-center justify-center p-2 border-2 border-dashed border-slate-300 rounded-lg relative h-32">
                    <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
                    <span class="text-xs text-slate-400">Upload Photo</span>
                </div>
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Full Name *</label>
                        <input name="name" id="student-name" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Full Name" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">RFID Code / ID (Optional)</label>
                        <input name="rfid_code" id="student-rfid" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Scan Card or Type ID" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">NISN (Optional)</label>
                        <input name="nisn" id="student-nisn" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="NISN" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Phone (WhatsApp)</label>
                        <input name="phone" id="student-phone" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 628123..." />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Gender</label>
                        <select name="gender" id="student-gender" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Assign Class *</label>
                        <select name="class_id" id="student-class" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="">- Select Class -</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col md:flex-row justify-between items-center gap-4 border-t pt-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('management.students.export') }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">Export</a>
                    <a href="{{ asset('templates/students_import_template.xlsx') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium" download>Template</a>
                    <label class="text-green-600 cursor-pointer text-sm font-medium">
                        Import
                        <input type="file" name="file" form="student-import-form" accept=".xlsx,.xls,.csv" class="hidden" onchange="document.getElementById('student-import-form').submit()" />
                    </label>
                </div>
                <div class="flex items-center gap-2">
                    <button id="student-cancel" type="button" class="hidden bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300 text-sm transition">Cancel</button>
                    <button id="student-submit" class="bg-indigo-600 text-white px-8 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">Simpan Siswa</button>
                </div>
            </div>
        </form>
        <div class="flex items-center justify-end">
            <button id="student-card-open" type="button" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Cetak Kartu Barcode Siswa</button>
        </div>
        <form id="student-import-form" method="post" action="{{ route('management.students.import') }}" enctype="multipart/form-data">
            @csrf
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">NISN</th>
                        <th class="p-3">ID / RFID</th>
                        <th class="p-3">Gender</th>
                        <th class="p-3">Class</th>
                        <th class="p-3">Contact</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    @if($student->photo)
                                        <img src="{{ $student->photo }}" alt="" class="w-10 h-10 rounded-full object-cover border border-slate-200" />
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-500 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-slate-800">{{ $student->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 text-xs text-slate-600">{{ $student->nisn ?? '-' }}</td>
                            <td class="p-3 font-mono text-xs text-slate-600">{{ $student->rfid_code }}</td>
                            <td class="p-3">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="p-3">
                                @php($assignedClass = $classes->firstWhere('id', $student->class_id))
                                @if($assignedClass)
                                    <span class="bg-indigo-50 text-indigo-600 px-2 py-1 rounded text-xs font-semibold">{{ $assignedClass->name }}</span>
                                @else
                                    <span class="text-slate-400 text-xs italic">-</span>
                                @endif
                            </td>
                            <td class="p-3 text-xs text-slate-600">{{ $student->phone ?? '-' }}</td>
                            <td class="p-3 text-right">
                                <button
                                    type="button"
                                    class="text-orange-600 hover:text-orange-800 p-2"
                                    data-edit-student="{{ $student->id }}"
                                    data-edit-name="{{ $student->name }}"
                                    data-edit-nisn="{{ $student->nisn }}"
                                    data-edit-rfid="{{ $student->rfid_code }}"
                                    data-edit-phone="{{ $student->phone }}"
                                    data-edit-gender="{{ $student->gender }}"
                                    data-edit-class="{{ $student->class_id }}"
                                >
                                    Edit
                                </button>
                                <form method="post" action="{{ route('management.members.delete') }}">
                                    @csrf
                                    <input type="hidden" name="member_id" value="{{ $student->id }}" />
                                    <button class="text-red-600 hover:text-red-800 p-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">Tidak ada siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="student-card-panel" class="hidden rounded-lg border border-slate-200 bg-white p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                <h3 class="text-lg font-semibold text-slate-800">Kartu Barcode Siswa</h3>
                <p class="text-sm text-slate-500">{{ $students->count() }} siswa</p>
                </div>
                <div class="flex items-center gap-2">
                    <button id="student-card-download-png" type="button" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700 transition">Download PNG</button>
                    <button id="student-card-download-jpg" type="button" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-amber-600 transition">Download JPG</button>
                    <button id="student-card-print" type="button" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">Print</button>
                    <button id="student-card-close" type="button" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-sm hover:bg-slate-200 transition">Close</button>
                </div>
            </div>
            <div id="student-card-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        </div>
    </div>

    <div id="tab-teachers" class="tab-panel space-y-6 {{ $activeTab === 'teachers' ? '' : 'hidden' }}">
        <form id="teacher-form" method="post" action="{{ route('management.teachers.store') }}" enctype="multipart/form-data" class="bg-slate-50 p-6 rounded-xl border border-slate-200 mb-8">
            @csrf
            <input type="hidden" name="active_tab" value="teachers" />
            <input type="hidden" name="teacher_id" id="teacher-id" />
            <h3 id="teacher-form-title" class="text-md font-semibold mb-4 text-slate-700">Add New Teacher / Staff</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-1 flex flex-col items-center justify-center p-2 border-2 border-dashed border-slate-300 rounded-lg relative h-32">
                    <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
                    <span class="text-xs text-slate-400">Upload Photo</span>
                </div>
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Full Name *</label>
                        <input name="name" id="teacher-name" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Full Name" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">RFID Code / ID *</label>
                        <input name="rfid_code" id="teacher-rfid" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Scan Card or Type ID" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">NIP / NUPTK (Optional)</label>
                        <input name="nip_nuptk" id="teacher-nip" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="NIP / NUPTK" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Position</label>
                        <select name="teacher_role" id="teacher-role" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            @foreach($teacherRoles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Phone (WhatsApp)</label>
                        <input name="phone" id="teacher-phone" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 628123..." />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Gender</label>
                        <select name="gender" id="teacher-gender" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Assigned Class (Optional)</label>
                        <select name="class_id" id="teacher-class" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                            <option value="">- No Class -</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col md:flex-row justify-between items-center gap-4 border-t pt-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('management.teachers.export') }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">Export</a>
                    <a href="{{ asset('templates/teachers_import_template.xlsx') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium" download>Template</a>
                    <label class="text-green-600 cursor-pointer text-sm font-medium">
                        Import
                        <input type="file" name="file" form="teacher-import-form" accept=".xlsx,.xls,.csv" class="hidden" onchange="document.getElementById('teacher-import-form').submit()" />
                    </label>
                </div>
                <div class="flex items-center gap-2">
                    <button id="teacher-cancel" type="button" class="hidden bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300 text-sm transition">Cancel</button>
                    <button id="teacher-submit" class="bg-indigo-600 text-white px-8 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">Save Teacher / Staff</button>
                </div>
            </div>
        </form>
        <div class="flex items-center justify-end">
            <button id="teacher-barcode-open" type="button" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Generate Barcode</button>
            <button id="teacher-barcode-print-open" type="button" class="ml-4 text-indigo-600 hover:text-indigo-800 text-sm font-medium">Cetak Barcode Guru</button>
        </div>
        <form id="teacher-import-form" method="post" action="{{ route('management.teachers.import') }}" enctype="multipart/form-data">
            @csrf
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="p-3">Name / Position</th>
                        <th class="p-3">ID / RFID</th>
                        <th class="p-3">NIP / NUPTK</th>
                        <th class="p-3">Contact</th>
                        <th class="p-3">Class</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    @if($teacher->photo)
                                        <img src="{{ $teacher->photo }}" alt="" class="w-10 h-10 rounded-full object-cover border border-slate-200" />
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-500 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-slate-800">{{ $teacher->name }}</div>
                                        <div class="text-xs text-indigo-600">{{ $teacher->teacher_role }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">
                                <div class="font-mono text-slate-600">{{ $teacher->rfid_code }}</div>
                                <div class="text-[10px] text-slate-400 uppercase tracking-wider">RFID TAG</div>
                            </td>
                            <td class="p-3 text-xs text-slate-600">{{ $teacher->nip_nuptk ?? '-' }}</td>
                            <td class="p-3 text-xs text-slate-600">{{ $teacher->phone ?? '-' }}</td>
                            <td class="p-3">
                                @php($assignedClass = $classes->firstWhere('id', $teacher->class_id))
                                @if($assignedClass)
                                    <span class="bg-indigo-50 text-indigo-600 px-2 py-1 rounded text-xs font-semibold">{{ $assignedClass->name }}</span>
                                @else
                                    <span class="text-slate-400 text-xs italic">-</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <span class="bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide">Active</span>
                            </td>
                            <td class="p-3 text-right">
                                <button
                                    type="button"
                                    class="text-orange-600 hover:text-orange-800 p-2"
                                    data-edit-teacher="{{ $teacher->id }}"
                                    data-edit-name="{{ $teacher->name }}"
                                    data-edit-nip="{{ $teacher->nip_nuptk }}"
                                    data-edit-rfid="{{ $teacher->rfid_code }}"
                                    data-edit-phone="{{ $teacher->phone }}"
                                    data-edit-gender="{{ $teacher->gender }}"
                                    data-edit-role="{{ $teacher->teacher_role }}"
                                    data-edit-class="{{ $teacher->class_id }}"
                                >
                                    Edit
                                </button>
                                <form method="post" action="{{ route('management.members.delete') }}">
                                    @csrf
                                    <input type="hidden" name="member_id" value="{{ $teacher->id }}" />
                                    <button class="text-red-600 hover:text-red-800 p-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">No teachers or staff members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="teacher-barcode-panel" class="hidden rounded-lg border border-slate-200 bg-white p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Barcode Absen Guru & Staff</h3>
                    <p class="text-sm text-slate-500">{{ $teachers->count() }} guru & staff</p>
                </div>
                <div class="flex items-center gap-2">
                    <button id="teacher-barcode-print" type="button" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">Print</button>
                    <button id="teacher-barcode-close" type="button" class="bg-slate-100 text-slate-700 px-4 py-2 rounded-lg text-sm hover:bg-slate-200 transition">Close</button>
                </div>
            </div>
            <div id="teacher-barcode-list" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    const studentsByClass = @json($studentsByClass);
    const studentsList = @json($studentsList);
    const teachersList = @json($teachersList);
    const schoolProfile = @json([
        'name' => $schoolName,
        'address' => $schoolAddress,
    ]);
    const buttons = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.dataset.tab;
            panels.forEach((panel) => panel.classList.add('hidden'));
            document.getElementById('tab-' + target).classList.remove('hidden');
            buttons.forEach((btn) => {
                btn.classList.remove('text-indigo-600', 'border-b-2', 'border-indigo-600');
                btn.classList.add('text-slate-500');
            });
            button.classList.add('text-indigo-600', 'border-b-2', 'border-indigo-600');
            button.classList.remove('text-slate-500');
        });
    });

    const classForm = document.getElementById('class-form');
    const classId = document.getElementById('class-id');
    const className = document.getElementById('class-name');
    const classYear = document.getElementById('class-year');
    const classTitle = document.getElementById('class-form-title');
    const classSubmit = document.getElementById('class-submit');
    const classCancel = document.getElementById('class-cancel');

    document.querySelectorAll('[data-edit-class]').forEach((button) => {
        button.addEventListener('click', () => {
            classId.value = button.dataset.editClass;
            className.value = button.dataset.editName;
            classYear.value = button.dataset.editYear;
            classTitle.textContent = 'Edit Class';
            classSubmit.textContent = 'Update Class';
            classCancel.classList.remove('hidden');
            classForm.action = '{{ route('management.classes.update') }}';
        });
    });

    classCancel.addEventListener('click', () => {
        classId.value = '';
        className.value = '';
        classYear.value = '2025/2026';
        classTitle.textContent = 'Add New Class';
        classSubmit.textContent = 'Add Class';
        classCancel.classList.add('hidden');
        classForm.action = '{{ route('management.classes.store') }}';
    });

    const barcodePanel = document.getElementById('barcode-panel');
    const barcodeList = document.getElementById('barcode-list');
    const barcodeClassName = document.getElementById('barcode-class-name');
    const barcodeClose = document.getElementById('barcode-close');
    const barcodePrint = document.getElementById('barcode-print');

    const renderBarcodes = (students = []) => {
        barcodeList.innerHTML = '';
        if (!students.length) {
            barcodeList.innerHTML = '<div class="col-span-full text-sm text-slate-500">Tidak ada siswa untuk kelas ini.</div>';
            return;
        }

        students.forEach((student) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded-lg p-3 flex flex-col items-center gap-2';
            wrapper.innerHTML = `
                <div class="barcode-qr"></div>
                <div class="text-center">
                    <div class="text-sm font-semibold text-slate-800">${student.name}</div>
                    <div class="text-xs text-slate-500">${student.nisn || 'No NISN'}</div>
                </div>
            `;
            barcodeList.appendChild(wrapper);
            const qrContainer = wrapper.querySelector('.barcode-qr');
            new QRCode(qrContainer, {
                text: student.qr_code,
                width: 110,
                height: 110,
            });
        });
    };

    document.querySelectorAll('[data-barcode-class]').forEach((button) => {
        button.addEventListener('click', () => {
            const classId = button.dataset.barcodeClass;
            const className = button.dataset.barcodeName;
            const students = studentsByClass[classId] || [];
            barcodeClassName.textContent = `${className} · ${students.length} siswa`;
            renderBarcodes(students);
            barcodePanel.classList.remove('hidden');
            barcodePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    barcodeClose.addEventListener('click', () => {
        barcodePanel.classList.add('hidden');
    });

    barcodePrint.addEventListener('click', () => {
        window.print();
    });

    const teacherBarcodePanel = document.getElementById('teacher-barcode-panel');
    const teacherBarcodeList = document.getElementById('teacher-barcode-list');
    const teacherBarcodeClose = document.getElementById('teacher-barcode-close');
    const teacherBarcodePrint = document.getElementById('teacher-barcode-print');
    const teacherBarcodeOpen = document.getElementById('teacher-barcode-open');
    const teacherBarcodePrintOpen = document.getElementById('teacher-barcode-print-open');
    const teacherForm = document.getElementById('teacher-form');
    const teacherId = document.getElementById('teacher-id');
    const teacherName = document.getElementById('teacher-name');
    const teacherNip = document.getElementById('teacher-nip');
    const teacherRfid = document.getElementById('teacher-rfid');
    const teacherPhone = document.getElementById('teacher-phone');
    const teacherGender = document.getElementById('teacher-gender');
    const teacherRole = document.getElementById('teacher-role');
    const teacherClass = document.getElementById('teacher-class');
    const teacherFormTitle = document.getElementById('teacher-form-title');
    const teacherSubmit = document.getElementById('teacher-submit');
    const teacherCancel = document.getElementById('teacher-cancel');

    const renderTeacherBarcodes = (teachers = []) => {
        teacherBarcodeList.innerHTML = '';
        if (!teachers.length) {
            teacherBarcodeList.innerHTML = '<div class="col-span-full text-sm text-slate-500">No teachers or staff members found.</div>';
            return;
        }

        teachers.forEach((teacher) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded-lg p-3 flex flex-col items-center gap-2';
            wrapper.innerHTML = `
                <div class="barcode-qr"></div>
                <div class="text-center">
                    <div class="text-sm font-semibold text-slate-800">${teacher.name}</div>
                </div>
            `;
            teacherBarcodeList.appendChild(wrapper);
            const qrContainer = wrapper.querySelector('.barcode-qr');
            new QRCode(qrContainer, {
                text: teacher.qr_code,
                width: 110,
                height: 110,
            });
        });
    };

    teacherBarcodeOpen.addEventListener('click', () => {
        renderTeacherBarcodes(teachersList);
        teacherBarcodePanel.classList.remove('hidden');
        teacherBarcodePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    teacherBarcodePrintOpen.addEventListener('click', () => {
        renderTeacherBarcodes(teachersList);
        teacherBarcodePanel.classList.remove('hidden');
        teacherBarcodePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    teacherBarcodeClose.addEventListener('click', () => {
        teacherBarcodePanel.classList.add('hidden');
    });

    teacherBarcodePrint.addEventListener('click', () => {
        window.print();
    });

    document.querySelectorAll('[data-edit-teacher]').forEach((button) => {
        button.addEventListener('click', () => {
            teacherId.value = button.dataset.editTeacher;
            teacherName.value = button.dataset.editName || '';
            teacherNip.value = button.dataset.editNip || '';
            teacherRfid.value = button.dataset.editRfid || '';
            teacherPhone.value = button.dataset.editPhone || '';
            teacherGender.value = button.dataset.editGender || 'L';
            teacherRole.value = button.dataset.editRole || '';
            teacherClass.value = button.dataset.editClass || '';
            teacherFormTitle.textContent = 'Edit Teacher / Staff';
            teacherSubmit.textContent = 'Update Teacher / Staff';
            teacherCancel.classList.remove('hidden');
            teacherForm.action = '{{ route('management.teachers.update') }}';
        });
    });

    teacherCancel.addEventListener('click', () => {
        teacherId.value = '';
        teacherName.value = '';
        teacherNip.value = '';
        teacherRfid.value = '';
        teacherPhone.value = '';
        teacherGender.value = 'L';
        teacherRole.value = '';
        teacherClass.value = '';
        teacherFormTitle.textContent = 'Add New Teacher / Staff';
        teacherSubmit.textContent = 'Save Teacher / Staff';
        teacherCancel.classList.add('hidden');
        teacherForm.action = '{{ route('management.teachers.store') }}';
    });

    const studentCardPanel = document.getElementById('student-card-panel');
    const studentCardList = document.getElementById('student-card-list');
    const studentCardClose = document.getElementById('student-card-close');
    const studentCardPrint = document.getElementById('student-card-print');
    const studentCardOpen = document.getElementById('student-card-open');
    const studentCardDownloadPng = document.getElementById('student-card-download-png');
    const studentCardDownloadJpg = document.getElementById('student-card-download-jpg');
    const studentForm = document.getElementById('student-form');
    const studentId = document.getElementById('student-id');
    const studentName = document.getElementById('student-name');
    const studentNisn = document.getElementById('student-nisn');
    const studentRfid = document.getElementById('student-rfid');
    const studentPhone = document.getElementById('student-phone');
    const studentGender = document.getElementById('student-gender');
    const studentClass = document.getElementById('student-class');
    const studentFormTitle = document.getElementById('student-form-title');
    const studentSubmit = document.getElementById('student-submit');
    const studentCancel = document.getElementById('student-cancel');

    const renderStudentCards = (students = []) => {
        studentCardList.innerHTML = '';
        if (!students.length) {
            studentCardList.innerHTML = '<div class="col-span-full text-sm text-slate-500">Tidak ada siswa.</div>';
            return;
        }

        students.forEach((student) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded-xl p-4 flex flex-col gap-3';
            wrapper.dataset.filename = (student.name || 'student').replace(/[^a-z0-9]+/gi, '_').toLowerCase();
            wrapper.innerHTML = `
                <div class="flex items-start justify-between gap-3">
                    <div class="student-card-qr"></div>
                </div>
            `;
            studentCardList.appendChild(wrapper);
            const qrContainer = wrapper.querySelector('.student-card-qr');
            new QRCode(qrContainer, {
                text: student.qr_code,
                width: 76,
                height: 76,
            });
        });
    };

    studentCardOpen.addEventListener('click', () => {
        renderStudentCards(studentsList);
        studentCardPanel.classList.remove('hidden');
        studentCardPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    studentCardClose.addEventListener('click', () => {
        studentCardPanel.classList.add('hidden');
    });

    studentCardPrint.addEventListener('click', () => {
        window.print();
    });

    const downloadQrImages = (type) => {
        const cards = studentCardList.querySelectorAll('.student-card-qr');
        cards.forEach((card, index) => {
            const wrapper = card.closest('[data-filename]');
            const baseName = wrapper?.dataset.filename || `student_${index + 1}`;
            const canvas = card.querySelector('canvas');
            const img = card.querySelector('img');
            if (canvas) {
                const dataUrl = canvas.toDataURL(type === 'jpg' ? 'image/jpeg' : 'image/png', 0.92);
                const link = document.createElement('a');
                link.href = dataUrl;
                link.download = `${baseName}.${type === 'jpg' ? 'jpg' : 'png'}`;
                link.click();
                return;
            }
            if (img) {
                const tempCanvas = document.createElement('canvas');
                tempCanvas.width = img.naturalWidth || 76;
                tempCanvas.height = img.naturalHeight || 76;
                const ctx = tempCanvas.getContext('2d');
                ctx.drawImage(img, 0, 0, tempCanvas.width, tempCanvas.height);
                const dataUrl = tempCanvas.toDataURL(type === 'jpg' ? 'image/jpeg' : 'image/png', 0.92);
                const link = document.createElement('a');
                link.href = dataUrl;
                link.download = `${baseName}.${type === 'jpg' ? 'jpg' : 'png'}`;
                link.click();
            }
        });
    };

    studentCardDownloadPng.addEventListener('click', () => {
        downloadQrImages('png');
    });

    studentCardDownloadJpg.addEventListener('click', () => {
        downloadQrImages('jpg');
    });

    document.querySelectorAll('[data-edit-student]').forEach((button) => {
        button.addEventListener('click', () => {
            studentId.value = button.dataset.editStudent;
            studentName.value = button.dataset.editName || '';
            studentNisn.value = button.dataset.editNisn || '';
            studentRfid.value = button.dataset.editRfid || '';
            studentPhone.value = button.dataset.editPhone || '';
            studentGender.value = button.dataset.editGender || 'L';
            studentClass.value = button.dataset.editClass || '';
            studentFormTitle.textContent = 'Edit Siswa';
            studentSubmit.textContent = 'Update Siswa';
            studentCancel.classList.remove('hidden');
            studentForm.action = '{{ route('management.students.update') }}';
        });
    });

    studentCancel.addEventListener('click', () => {
        studentId.value = '';
        studentName.value = '';
        studentNisn.value = '';
        studentRfid.value = '';
        studentPhone.value = '';
        studentGender.value = 'L';
        studentClass.value = '';
        studentFormTitle.textContent = 'Tambah Siswa Baru';
        studentSubmit.textContent = 'Simpan Siswa';
        studentCancel.classList.add('hidden');
        studentForm.action = '{{ route('management.students.store') }}';
    });
</script>
<style>
    .student-card-qr > canvas,
    .student-card-qr > img {
        width: 2cm !important;
        height: 2cm !important;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #barcode-panel,
        #barcode-panel *,
        #teacher-barcode-panel,
        #teacher-barcode-panel *,
        #student-card-panel,
        #student-card-panel * {
            visibility: visible;
        }
        #barcode-panel,
        #teacher-barcode-panel,
        #student-card-panel {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
@endpush
