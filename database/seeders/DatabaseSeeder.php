<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\SchoolClass;
use App\Models\SchoolProfile;
use App\Models\User;
use App\Models\WhatsappConfig;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $classA = SchoolClass::create([
            'name' => '10 A',
            'academic_year' => '2025/2026',
        ]);

        $classB = SchoolClass::create([
            'name' => '10 B',
            'academic_year' => '2025/2026',
        ]);

        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'role' => 'SUPERADMIN',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'Petugas Piket',
            'username' => 'petugas',
            'role' => 'PETUGAS',
            'password' => Hash::make('123'),
        ]);

        User::create([
            'name' => 'Guru Wali 10A',
            'username' => 'wali10a',
            'role' => 'WALI_KELAS',
            'assigned_class_id' => $classA->id,
            'password' => Hash::make('123'),
        ]);

        Member::create([
            'name' => 'Ahmad Siswa',
            'type' => 'STUDENT',
            'rfid_code' => '123456',
            'qr_code' => 'S-123456',
            'phone' => '628123456789',
            'class_id' => $classA->id,
            'gender' => 'L',
            'nisn' => '0012345678',
        ]);

        Member::create([
            'name' => 'Budi Santoso',
            'type' => 'STUDENT',
            'rfid_code' => '654321',
            'qr_code' => 'S-654321',
            'phone' => '628987654321',
            'class_id' => $classA->id,
            'gender' => 'L',
            'nisn' => '0019876543',
        ]);

        Member::create([
            'name' => 'Siti Aminah',
            'type' => 'STUDENT',
            'rfid_code' => '112233',
            'qr_code' => 'S-112233',
            'phone' => '62811223344',
            'class_id' => $classB->id,
            'gender' => 'P',
            'nisn' => '0021122334',
        ]);

        Member::create([
            'name' => 'Pak Guru Matematika',
            'type' => 'TEACHER',
            'rfid_code' => '998877',
            'qr_code' => 'T-998877',
            'phone' => '62855555555',
            'gender' => 'L',
            'teacher_role' => 'Guru Mata Pelajaran',
        ]);

        SchoolProfile::create([
            'name' => 'SD AL-FATAH',
            'npsn' => '20219525',
            'address' => 'Jl. Sukaleueur, Babakan Asih, Kec. Bojongloa Kaler, Kota Bandung, Jawa Barat 40232',
            'principal' => 'Pitrian Damayanti, S.Pd',
            'phone' => '(022) ',
            'email' => 'rapor.sdalfatah@gmail.com',
            'website' => 'http://simdik.bandung.go.id/npsn/20219525',
            'vision' => 'Terwujudnya lulusan yang kompeten, berkarakter, dan berwawasan global.',
            'mission' => "1. Menyelenggarakan pendidikan berkualitas berbasis teknologi.\n2. Mengembangkan potensi siswa secara holistik.\n3. Menjalin kemitraan strategis dengan dunia industri.",
        ]);

        WhatsappConfig::create([
            'api_key' => '',
            'is_active' => false,
        ]);
    }
}
