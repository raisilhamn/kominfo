<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Admin user
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->assignRole('admin');

        // === JABATAN ===
        $jabatanData = [
            ['nama_jabatan' => 'Staff IT', 'gaji_pokok' => 3000000],
            ['nama_jabatan' => 'Programmer', 'gaji_pokok' => 4000000],
            ['nama_jabatan' => 'Senior Programmer', 'gaji_pokok' => 6000000],
            ['nama_jabatan' => 'Manager IT', 'gaji_pokok' => 8000000],
        ];
        foreach ($jabatanData as $j) {
            Jabatan::create($j);
        }

        // === PEGAWAI ===
        $pegawaiData = [
            ['nama' => 'Andi Pratama', 'gelar' => 'S1', 'id_jabatan' => 2],
            ['nama' => 'Budi Hartono', 'gelar' => 'D3', 'id_jabatan' => 1],
            ['nama' => 'Clara Wijaya', 'gelar' => 'S2', 'id_jabatan' => 3],
            ['nama' => 'Dian Novita', 'gelar' => 'S1', 'id_jabatan' => 4],
            ['nama' => 'Taufik Hidayat', 'gelar' => 'D3', 'id_jabatan' => 1],
        ];
        foreach ($pegawaiData as $p) {
            Pegawai::create($p);
        }

        // Link pegawai 1 (Andi) to user account
        $viewer = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);
        $viewer->assignRole('user');
        Pegawai::where('id_pegawai', 1)->update(['user_id' => $viewer->id]);

        // === PRESENSI ===
        $presensiData = [
            ['id_pegawai' => 1, 'tanggal' => '2025-01-02', 'status_hadir' => 'hadir', 'jam_masuk' => '09:05:00', 'jam_keluar' => '17:30:00', 'terlambat_menit' => 5, 'lembur_menit' => 30],
            ['id_pegawai' => 1, 'tanggal' => '2025-01-03', 'status_hadir' => 'hadir', 'jam_masuk' => '09:00:00', 'jam_keluar' => '16:50:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 1, 'tanggal' => '2025-01-04', 'status_hadir' => 'hadir', 'jam_masuk' => '09:20:00', 'jam_keluar' => '18:00:00', 'terlambat_menit' => 20, 'lembur_menit' => 60],
            ['id_pegawai' => 1, 'tanggal' => '2025-01-05', 'status_hadir' => 'alpa', 'jam_masuk' => null, 'jam_keluar' => null, 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 1, 'tanggal' => '2025-01-06', 'status_hadir' => 'hadir', 'jam_masuk' => '08:50:00', 'jam_keluar' => '17:15:00', 'terlambat_menit' => 0, 'lembur_menit' => 15],
            ['id_pegawai' => 2, 'tanggal' => '2025-01-02', 'status_hadir' => 'hadir', 'jam_masuk' => '09:00:00', 'jam_keluar' => '17:00:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 2, 'tanggal' => '2025-01-03', 'status_hadir' => 'hadir', 'jam_masuk' => '09:10:00', 'jam_keluar' => '17:05:00', 'terlambat_menit' => 10, 'lembur_menit' => 5],
            ['id_pegawai' => 2, 'tanggal' => '2025-01-04', 'status_hadir' => 'hadir', 'jam_masuk' => '09:00:00', 'jam_keluar' => '17:00:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 2, 'tanggal' => '2025-01-05', 'status_hadir' => 'hadir', 'jam_masuk' => '09:30:00', 'jam_keluar' => '17:10:00', 'terlambat_menit' => 30, 'lembur_menit' => 10],
            ['id_pegawai' => 2, 'tanggal' => '2025-01-06', 'status_hadir' => 'hadir', 'jam_masuk' => '08:55:00', 'jam_keluar' => '16:55:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 3, 'tanggal' => '2025-01-02', 'status_hadir' => 'hadir', 'jam_masuk' => '09:00:00', 'jam_keluar' => '19:00:00', 'terlambat_menit' => 0, 'lembur_menit' => 120],
            ['id_pegawai' => 3, 'tanggal' => '2025-01-03', 'status_hadir' => 'hadir', 'jam_masuk' => '09:40:00', 'jam_keluar' => '17:20:00', 'terlambat_menit' => 40, 'lembur_menit' => 20],
            ['id_pegawai' => 3, 'tanggal' => '2025-01-04', 'status_hadir' => 'alpa', 'jam_masuk' => null, 'jam_keluar' => null, 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 3, 'tanggal' => '2025-01-05', 'status_hadir' => 'hadir', 'jam_masuk' => '08:55:00', 'jam_keluar' => '17:10:00', 'terlambat_menit' => 0, 'lembur_menit' => 10],
            ['id_pegawai' => 4, 'tanggal' => '2025-01-02', 'status_hadir' => 'hadir', 'jam_masuk' => '08:45:00', 'jam_keluar' => '17:30:00', 'terlambat_menit' => 0, 'lembur_menit' => 30],
            ['id_pegawai' => 4, 'tanggal' => '2025-01-03', 'status_hadir' => 'hadir', 'jam_masuk' => '08:50:00', 'jam_keluar' => '17:00:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 4, 'tanggal' => '2025-01-04', 'status_hadir' => 'hadir', 'jam_masuk' => '08:40:00', 'jam_keluar' => '18:00:00', 'terlambat_menit' => 0, 'lembur_menit' => 60],
            ['id_pegawai' => 4, 'tanggal' => '2025-01-05', 'status_hadir' => 'hadir', 'jam_masuk' => '08:55:00', 'jam_keluar' => '16:50:00', 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 5, 'tanggal' => '2025-01-02', 'status_hadir' => 'hadir', 'jam_masuk' => '09:30:00', 'jam_keluar' => '17:05:00', 'terlambat_menit' => 30, 'lembur_menit' => 5],
            ['id_pegawai' => 5, 'tanggal' => '2025-01-03', 'status_hadir' => 'hadir', 'jam_masuk' => '10:00:00', 'jam_keluar' => '17:00:00', 'terlambat_menit' => 60, 'lembur_menit' => 0],
            ['id_pegawai' => 5, 'tanggal' => '2025-01-04', 'status_hadir' => 'hadir', 'jam_masuk' => '09:50:00', 'jam_keluar' => '18:00:00', 'terlambat_menit' => 50, 'lembur_menit' => 60],
            ['id_pegawai' => 5, 'tanggal' => '2025-01-05', 'status_hadir' => 'alpa', 'jam_masuk' => null, 'jam_keluar' => null, 'terlambat_menit' => 0, 'lembur_menit' => 0],
            ['id_pegawai' => 5, 'tanggal' => '2025-01-06', 'status_hadir' => 'hadir', 'jam_masuk' => '09:45:00', 'jam_keluar' => '17:10:00', 'terlambat_menit' => 45, 'lembur_menit' => 10],
        ];
        foreach ($presensiData as $p) {
            Presensi::create($p);
        }
    }
}
