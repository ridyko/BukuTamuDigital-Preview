<?php
/**
 * Script untuk memaketkan aplikasi agar siap upload ke hosting.
 * Menghapus file sampah dan membuat ZIP.
 */

$zipName = 'siap_upload.zip';
$excluded = [
    '.git',
    '.github',
    '.vscode',
    'node_modules',
    'storage/framework/cache/data/*',
    'storage/framework/sessions/*',
    'storage/framework/views/*.php',
    'storage/logs/*.log',
    'tests',
    'siap_upload.zip',
    '.env', // .env jangan diupload (buat baru di server)
];

echo "--- Persiapan Paket Hosting ---\n";

// 1. Bersihkan Cache Laravel
echo "Clearing Laravel Cache...\n";
shell_exec('php artisan optimize:clear');

// 2. Buat ZIP (Menggunakan command line zip untuk efisiensi di Mac)
echo "Creating ZIP file: {$zipName}...\n";
$excludeFlags = "";
foreach ($excluded as $ex) {
    $excludeFlags .= " -x \"$ex\"";
}

$cmd = "zip -r $zipName . $excludeFlags";
shell_exec($cmd);

if (file_exists($zipName)) {
    echo "SUCCESS! File '{$zipName}' telah dibuat.\n";
    echo "Silakan upload file ini ke hosting Anda.\n";
} else {
    echo "FAILED: Gagal membuat file ZIP.\n";
}
