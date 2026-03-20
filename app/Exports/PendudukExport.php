<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendudukExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;
    private $rowNumber = 0;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'No KK',
            'NIK',
            'Nama Lengkap',
            'L/P',            // Header sudah L/P
            'TTL',
            'SHDK',
            'Status',
            'Pendidikan',
            'Pekerjaan',
            'Alamat'
        ];
    }

    public function map($p): array
    {
        $this->rowNumber++;

        // 1. Logika Nama: Tambah label (Kepala)
        $nama = $p->nama;
        if ($p->is_kepala_keluarga) {
            $nama .= ' (Kepala)';
        }

        // 2. Logika Jenis Kelamin: Ambil Huruf Depan Saja & Huruf Besar
        // Contoh: "Laki-laki" -> "L", "Perempuan" -> "P", "l" -> "L"
        $jk = strtoupper(substr($p->jenis_kelamin, 0, 1));

        return [
            $this->rowNumber,
            $p->no_kk . ' ',
            $p->nik . ' ',
            $nama,
            
            $jk, // <--- HASILNYA PASTI CUMA 1 HURUF (L/P)
            
            $p->tempat_lahir . ', ' . ($p->tgl_lahir ? date('d-m-Y', strtotime($p->tgl_lahir)) : '-'),
            ucwords(str_replace('_', ' ', $p->status_dalam_kk)),
            ucfirst($p->status_penduduk),
            $p->pendidikan_terakhir,
            $p->pekerjaan,
            "RT {$p->no_rt} / RW {$p->no_rw}, " . $p->alamat_lengkap
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
            'E' => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]], // Kolom L/P Rata Tengah
        ];
    }
}