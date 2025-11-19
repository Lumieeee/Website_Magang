<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LowonganSeeder extends Seeder
{
    public function run(): void
    {
        $lowongan = [
            [
                'id' => 1,
                'dept_id' => 1,
                'posisi' => 'Staff Akuntansi',
                'quota' => 12,
                'deskripsi' => 'Mengelola jurnal harian, rekonsiliasi, dan closing bulanan.'
            ],
            [
                'id' => 2,
                'dept_id' => 2,
                'posisi' => 'Business Development Officer',
                'quota' => 10,
                'deskripsi' => 'Riset pasar & membuka peluang kemitraan baru.'
            ],
            [
                'id' => 3,
                'dept_id' => 3,
                'posisi' => 'Software Engineer',
                'quota' => 3,
                'deskripsi' => 'Kembangkan fitur ERP/internal apps berbasis Laravel.'
            ],
            [
                'id' => 4,
                'dept_id' => 4,
                'posisi' => 'QA/QC Engineer',
                'quota' => 2,
                'deskripsi' => 'Uji kualitas proses/produk & dokumentasi standar.'
            ],
            [
                'id' => 5,
                'dept_id' => 4,
                'posisi' => 'HR Generalist',
                'quota' => 8,
                'deskripsi' => 'Rekrutmen, administrasi HR, dan dukungan employee relations.'
            ],
            [
                'id' => 6,
                'dept_id' => 5,
                'posisi' => 'Legal Officer (Contract)',
                'quota' => 5,
                'deskripsi' => 'Review kontrak, compliance, dan dokumentasi hukum.'
            ],
            [
                'id' => 7,
                'dept_id' => 8,
                'posisi' => 'Account Executive',
                'quota' => 10,
                'deskripsi' => 'Prospek klien, presentasi solusi, dan capai target penjualan.'
            ],
            [
                'id' => 8,
                'dept_id' => 9,
                'posisi' => 'Trainer Internal',
                'quota' => 5,
                'deskripsi' => 'Susun materi & melatih user terkait sistem/aplikasi.'
            ],
        ];
        DB::table('lowongan')->insert($lowongan);
    }
}
