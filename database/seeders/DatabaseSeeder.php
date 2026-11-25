<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // TODO 8: Tambahkan minimal 2 mata kuliah lagi dengan semester berbeda, 1 mahasiswa tambahan, 2 tugas, dan contoh data submission
        // 6. Mata Kuliah Tambahan dengan semester & SKS berbeda
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF201'],
            [
                'nama_mk' => 'Basis Data',
                'deskripsi' => 'Mata kuliah yang membahas perancangan basis data relasional, normalisasi, ERD, dan bahasa query SQL.',
                'sks' => 3,
                'semester' => 'Genap 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF101'],
            [
                'nama_mk' => 'Algoritma dan Pemrograman',
                'deskripsi' => 'Mata kuliah dasar yang membahas logika algoritma, struktur kontrol, fungsi, dan array.',
                'sks' => 2,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // 7. Akun Mahasiswa Tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'mahasiswa2@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        $course1->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);
        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'pending'],
        ]);

        // 8. Tugas Perkuliahan
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 1: Implementasi Routing & Middleware'],
            [
                'deskripsi' => 'Buatlah route terproteksi menggunakan middleware auth dan role pada aplikasi Laravel, lalu jelaskan alur request-nya.',
                'deadline' => now()->addDays(7),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Tugas 1: Perancangan ERD Sistem Akademik'],
            [
                'deskripsi' => 'Rancang ERD untuk sistem akademik sederhana yang terdiri dari entitas mahasiswa, dosen, mata kuliah, dan nilai.',
                'deadline' => now()->addDays(10),
            ]
        );

        // 9. Contoh Pengumpulan Tugas (Submission)
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Route dibungkus dengan middleware auth, lalu route khusus dosen dibungkus lagi dengan middleware role:dosen sehingga request diperiksa sebelum masuk ke controller.',
                'submitted_at' => now()->subDay(),
                'nilai' => 85,
                'catatan_dosen' => 'Penjelasan alur middleware sudah tepat. Pertahankan!',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Middleware digunakan untuk menyaring request. Saya menambahkan middleware auth pada route dashboard.',
                'submitted_at' => now()->subHours(5),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'ERD terdiri dari entitas Mahasiswa, Dosen, MataKuliah, dan Nilai dengan relasi many-to-many antara Mahasiswa dan MataKuliah.',
                'submitted_at' => now()->subHours(2),
                'nilai' => 65,
                'catatan_dosen' => 'Kardinalitas relasi belum lengkap, mohon diperbaiki.',
            ]
        );
    }
}
