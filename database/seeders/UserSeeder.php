<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $domain = \App\Models\Setting::get('app_email_domain', 'nusateknologi.co.id');

        // ── Super Admin ──────────────────────────────────────────
        User::create([
            'name'      => 'Super Admin',
            'email'     => 'admin@' . $domain,
            'password'  => Hash::make('admin123'),
            'role'      => 'superadmin',
            'position'  => 'Administrator Sistem',
            'phone'     => '081234567890',
            'is_active' => true,
        ]);

        // ── Resepsionis ──────────────────────────────────────────
        User::create([
            'name'      => 'Sari Resepsionis',
            'email'     => 'resepsionis@' . $domain,
            'password'  => Hash::make('resep123'),
            'role'      => 'receptionist',
            'position'  => 'Resepsionis / Front Desk',
            'phone'     => '081234567891',
            'is_active' => true,
        ]);

        // ── Staf / Karyawan ──────────────────────────────────────
        $staffList = [
            ['name' => 'Budi Prasetyo, S.T',    'email' => 'budi@' . $domain,      'position' => 'Manager IT Infrastructure'],
            ['name' => 'Dewi Anggraini, M.M',    'email' => 'dewi@' . $domain,      'position' => 'HR & General Affairs Manager'],
            ['name' => 'Ahmad Ridho, S.Kom',     'email' => 'ahmad@' . $domain,     'position' => 'Software Engineer Senior'],
            ['name' => 'Sri Mulyani, S.E',       'email' => 'sri@' . $domain,       'position' => 'Finance & Accounting Manager'],
            ['name' => 'Hendra Wijaya, M.T',     'email' => 'hendra@' . $domain,    'position' => 'Network & Security Engineer'],
            ['name' => 'Rina Marlina, S.Psi',    'email' => 'rina@' . $domain,      'position' => 'Human Resource Specialist'],
            ['name' => 'Direktur Utama',          'email' => 'direktur@' . $domain,  'position' => 'Direktur Utama'],
            ['name' => 'Manajer Operasional',     'email' => 'operasional@' . $domain, 'position' => 'Manajer Operasional'],
        ];

        foreach ($staffList as $staff) {
            User::create([
                'name'      => $staff['name'],
                'email'     => $staff['email'],
                'password'  => Hash::make('staff123'),
                'role'      => 'staff',
                'position'  => $staff['position'],
                'phone'     => null,
                'is_active' => true,
            ]);
        }
    }
}
