<?php

namespace Database\Seeders;

use App\Models\ErrorCategory;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $categories = [
            ['name' => 'Prosedural', 'description' => 'Kesalahan dalam mengikuti prosedur operasional standar', 'severity_level' => 'medium', 'color' => '#f59e0b'],
            ['name' => 'Komunikasi', 'description' => 'Kesalahan akibat miskomunikasi antar karyawan atau tim', 'severity_level' => 'medium', 'color' => '#3b82f6'],
            ['name' => 'Dokumentasi', 'description' => 'Kesalahan dalam pencatatan, pelaporan, atau pengarsipan dokumen', 'severity_level' => 'low', 'color' => '#6b7280'],
            ['name' => 'Teknis', 'description' => 'Kesalahan dalam pengoperasian sistem, mesin, atau perangkat teknis', 'severity_level' => 'high', 'color' => '#ef4444'],
            ['name' => 'Kepatuhan', 'description' => 'Kesalahan yang melanggar peraturan atau standar kepatuhan', 'severity_level' => 'critical', 'color' => '#dc2626'],
            ['name' => 'Penilaian', 'description' => 'Kesalahan dalam pengambilan keputusan atau penilaian situasi', 'severity_level' => 'high', 'color' => '#f97316'],
            ['name' => 'Administratif', 'description' => 'Kesalahan dalam proses administrasi dan data entry', 'severity_level' => 'low', 'color' => '#8b5cf6'],
            ['name' => 'Keamanan', 'description' => 'Kesalahan yang berkaitan dengan keamanan data atau aset perusahaan', 'severity_level' => 'critical', 'color' => '#991b1b'],
        ];

        foreach ($categories as $cat) {
            ErrorCategory::create($cat);
        }

        $units = ['Produksi', 'Gudang', 'Quality Control', 'Engineering', 'Administrasi', 'Keamanan'];

        foreach ($units as $name) {
            Unit::create(['name' => $name]);
        }
    }
}
