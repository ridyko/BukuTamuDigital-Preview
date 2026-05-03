<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ResetDemoDatabase extends Command
{
    protected $signature   = 'demo:reset {--force : Jalankan tanpa konfirmasi}';
    protected $description = 'Reset seluruh data demo (visitors, logs) dan seed ulang data awal – dijalankan otomatis setiap pukul 23:00 WIB';

    public function handle(): int
    {
        $this->info('');
        $this->info('╔═══════════════════════════════════════════╗');
        $this->info('║    🔄  DEMO DATABASE RESET  🔄             ║');
        $this->info('╚═══════════════════════════════════════════╝');
        $this->info('Waktu: ' . now()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') . ' WIB');
        $this->line('');

        if (!$this->option('force') && !$this->confirm('⚠️  Ini akan menghapus SEMUA data tamu & log. Lanjutkan?', true)) {
            $this->warn('Dibatalkan.');
            return self::FAILURE;
        }

        $this->line('🧹 Menghapus data lama...');

        // Hapus data transaksi saja, pertahankan users & settings
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('activity_logs')->truncate();
        DB::table('visitors')->truncate();
        DB::table('notifications')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->info('✅  Tabel visitors, activity_logs, notifications berhasil dikosongkan.');

        // Seed ulang data dummy
        $this->line('🌱 Mengisi data demo baru...');
        Artisan::call('db:seed', ['--class' => 'VisitorSeeder', '--force' => true]);
        $this->info('✅  Data demo berhasil di-seed ulang!');

        // Log ke file
        Log::channel('daily')->info('[DEMO RESET] Database demo berhasil di-reset pada ' . now()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') . ' WIB');

        $this->line('');
        $this->info('🎉  Reset selesai! Database demo sudah segar kembali.');
        $this->line('');

        return self::SUCCESS;
    }
}
