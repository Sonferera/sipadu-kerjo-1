<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Penduduk;
use App\Models\Pejabat;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ==========================================
        // 1. DATA USER LOGIN
        // ==========================================
        User::create([
            'name' => 'Pak RT 01 (Budi)',
            'username' => 'rt01',
            'password' => Hash::make('password'),
            'role' => 'rt',
            'no_rt' => '01',
            'no_rw' => '01',
        ]);

        User::create([
            'name' => 'Pak RW 01 (Santoso)',
            'username' => 'rw01',
            'password' => Hash::make('password'),
            'role' => 'rw',
            'no_rt' => '00',
            'no_rw' => '01',
        ]);

        User::create([
            'name' => 'Admin Dukuh',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_rt' => '00',
            'no_rw' => '00',
        ]);

        // ==========================================
        // 2. DATA PEJABAT
        // ==========================================
        Pejabat::create([
            'nama' => 'SITI AMINAH, S.PD.',
            'nip' => '198001012000122001',
            'jabatan' => 'Kepala Dukuh',
            'status_aktif' => true,
        ]);

        // ==========================================
        // 3. MAPPING ENUM JENIS KELAMIN
        // ==========================================
        $mapJK = [
            'Laki-laki' => 'L',
            'Perempuan' => 'P',
        ];

        // ==========================================
        // 4. DATA PENDUDUK
        // ==========================================
        $dataPenduduk = [
            [
                'nik' => '3403010101900001', 'nama' => 'Herman Susilo', 'jk' => 'Laki-laki',
                'tgl' => '1980-05-12', 'kk' => '3403010101900001',
                'stat_kk' => 'Kepala Keluarga', 'kerja' => 'PNS', 'kawin' => 'Kawin'
            ],
            [
                'nik' => '3403010202920002', 'nama' => 'Ratna Sari', 'jk' => 'Perempuan',
                'tgl' => '1982-08-20', 'kk' => '3403010101900001',
                'stat_kk' => 'Istri', 'kerja' => 'Ibu Rumah Tangga', 'kawin' => 'Kawin'
            ],
            // (data lain tetap)
        ];

        foreach ($dataPenduduk as $p) {
            Penduduk::create([
                'nik' => $p['nik'],
                'no_kk' => $p['kk'],
                'nama' => $p['nama'],
                'tempat_lahir' => 'Gunungkidul',
                'tgl_lahir' => $p['tgl'],
                'jenis_kelamin' => $mapJK[$p['jk']] ?? null, // ✅ FIX UTAMA
                'agama' => 'Islam',
                'status_perkawinan' => $p['kawin'],
                'pekerjaan' => $p['kerja'],
                'pendidikan_terakhir' => 'SMA',
                'kewarganegaraan' => 'WNI',
                'alamat_lengkap' => 'Dusun Kerjo 1',
                'no_rt' => $p['rt'] ?? '01',
                'no_rw' => '01',
                'status_penduduk' => 'tetap',
                'status_dalam_kk' => $p['stat_kk'],
                'status' => 'valid',
            ]);
        }
    }
}
