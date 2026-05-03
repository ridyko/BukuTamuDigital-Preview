<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed pengaturan default untuk mode demo.
     * Perusahaan: PT. Nusa Teknologi Persada
     */
    public function run(): void
    {
        $defaults = [
            'app_name'         => 'Buku Tamu Digital',
            'app_org'          => 'PT. Nusa Teknologi Persada',
            'app_email_domain' => 'nusateknologi.co.id',
            'app_address'      => 'Jl. Sudirman No. 88, Lantai 12, Jakarta Pusat 10220',
            'app_footer'       => '© ' . date('Y') . ' Buku Tamu Digital — PT. Nusa Teknologi Persada',
        ];

        foreach ($defaults as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
