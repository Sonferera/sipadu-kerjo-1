<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
    public function downloadDb()
    {
        // 1. Config
        $filename = "backup-sipadu-" . date('Y-m-d_H-i-s') . ".sql";
        $path = storage_path("app/" . $filename);

        $username = env('DB_USERNAME', 'root');
        $password = env('DB_PASSWORD', '');
        $database = env('DB_DATABASE', 'sipadu_kerjo');
        $host     = env('DB_HOST', '127.0.0.1');

        // 2. DETEKSI LOKASI MYSQLDUMP (Cek Manual Folder Anda!)
        // Tambahkan path lain jika XAMPP Anda bukan di C atau D
        $possiblePaths = [
            "C:\\xampp\\mysql\\bin\\mysqldump.exe",
            "D:\\xampp\\mysql\\bin\\mysqldump.exe",
            "E:\\xampp\\mysql\\bin\\mysqldump.exe",
        ];

        $mysqldumpPath = "";
        foreach ($possiblePaths as $p) {
            if (file_exists($p)) {
                $mysqldumpPath = $p;
                break;
            }
        }

        // DEBUG 1: Jika file mysqldump tidak ketemu sama sekali
        if (empty($mysqldumpPath)) {
            dd([
                'ERROR' => 'File mysqldump.exe TIDAK DITEMUKAN!',
                'Saran' => 'Cek di mana Anda install XAMPP. Apakah di C:\xampp atau folder lain?',
                'Path yang dicek' => $possiblePaths
            ]);
        }

        // 3. Command
        $passwordCmd = !empty($password) ? "--password=\"{$password}\"" : "";
        
        // Kita tambahkan 2>&1 agar error dari CMD tertangkap di variabel $output
        $command = "\"{$mysqldumpPath}\" --user=\"{$username}\" {$passwordCmd} --host=\"{$host}\" \"{$database}\" > \"{$path}\" 2>&1";

        // 4. Eksekusi
        $output = [];
        $returnVar = null;
        exec($command, $output, $returnVar);

        // DEBUG 2: Jika CMD Error (Return Var bukan 0) atau File Kosong
        if ($returnVar !== 0 || !file_exists($path) || filesize($path) === 0) {
            dd([
                'STATUS' => 'GAGAL EKSEKUSI CMD',
                'Pesan Error CMD' => $output, // Ini akan berisi alasan error dari Windows
                'Kode Error' => $returnVar,
                'Lokasi Mysqldump' => $mysqldumpPath,
                'Perintah Lengkap' => $command
            ]);
        }

        // 5. Sukses
        return response()->download($path)->deleteFileAfterSend(true);
    }
}