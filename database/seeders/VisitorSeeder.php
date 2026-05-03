<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Seeder;

class VisitorSeeder extends Seeder
{
    public function run(): void
    {
        $staff        = User::where('role', 'staff')->get();
        $receptionist = User::where('role', 'receptionist')->first();

        $sampleVisitors = [

            // ── HARI INI – Tamu Aktif (belum checkout) ──────────────────
            [
                'name'        => 'Rudi Firmansyah',
                'institution' => 'PT. Garuda Solusi Digital',
                'purpose'     => 'Presentasi penawaran software ERP untuk sistem keuangan',
                'phone'       => '08112233441',
                'check_in_at' => now()->subMinutes(30),
                'host'        => $staff->get(0),
                'status'      => 'active',
            ],
            [
                'name'        => 'Wulandari Putri, S.E',
                'institution' => 'Bank Central Nusantara',
                'purpose'     => 'Negosiasi kontrak layanan keuangan perusahaan Q3',
                'phone'       => '08198765432',
                'check_in_at' => now()->subMinutes(15),
                'host'        => $staff->get(3),
                'status'      => 'active',
            ],
            [
                'name'        => 'Faisal Hidayat',
                'institution' => 'PT. Andika Mitra Konstruksi',
                'purpose'     => 'Diskusi proyek pengembangan gedung baru fase 2',
                'phone'       => '08134567890',
                'check_in_at' => now()->subHours(1)->subMinutes(20),
                'host'        => $staff->get(7),
                'status'      => 'active',
            ],
            [
                'name'        => 'Putri Ramadhani',
                'institution' => 'Kementerian Komunikasi dan Informatika',
                'purpose'     => 'Audit keamanan data dan kepatuhan regulasi PDP',
                'phone'       => null,
                'check_in_at' => now()->subHours(2),
                'host'        => $staff->get(4),
                'status'      => 'active',
            ],

            // ── HARI INI – Sudah Checkout (self) ─────────────────────────
            [
                'name'           => 'Andrianto Kusuma',
                'institution'    => 'CV. Makmur Jaya Abadi',
                'purpose'        => 'Pengambilan dokumen MOU kerjasama distribusi',
                'phone'          => '08156789012',
                'check_in_at'    => now()->subHours(5),
                'check_out_at'   => now()->subHours(4)->subMinutes(10),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(1),
            ],
            [
                'name'           => 'Irma Susilawati, M.Si',
                'institution'    => 'Universitas Teknologi Nusantara',
                'purpose'        => 'Kerja sama penelitian bidang keamanan siber',
                'phone'          => '08123450001',
                'check_in_at'    => now()->subHours(4),
                'check_out_at'   => now()->subHours(3),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(2),
            ],
            [
                'name'           => 'Dimas Prasetya',
                'institution'    => 'Freelance Graphic Designer',
                'purpose'        => 'Penyerahan aset desain materi branding 2026',
                'phone'          => null,
                'check_in_at'    => now()->subHours(3)->subMinutes(30),
                'check_out_at'   => now()->subHours(2)->subMinutes(45),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(6),
            ],

            // ── HARI INI – Checkout oleh Resepsionis ─────────────────────
            [
                'name'           => 'Pak Surya Kurir',
                'institution'    => 'JNE Express',
                'purpose'        => 'Pengiriman paket peralatan kantor dari vendor',
                'phone'          => '08119988776',
                'check_in_at'    => now()->subHours(6),
                'check_out_at'   => now()->subHours(5)->subMinutes(45),
                'checkout_method'=> 'receptionist',
                'checkout_by_id' => $receptionist?->id,
                'status'         => 'checked_out',
                'host'           => null,
                'department'     => 'General Affairs',
            ],

            // ── KEMARIN ──────────────────────────────────────────────────
            [
                'name'           => 'Ir. Gunawan Santoso, M.T',
                'institution'    => 'Konsultan Manajemen PT. Visi Prima',
                'purpose'        => 'Evaluasi sistem manajemen mutu ISO 9001 tahunan',
                'phone'          => null,
                'check_in_at'    => now()->subDay()->setHour(9)->setMinute(0),
                'check_out_at'   => now()->subDay()->setHour(15)->setMinute(30),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(7),
            ],
            [
                'name'           => 'Nita Kurniasari',
                'institution'    => 'PT. Sigma Cloud Solutions',
                'purpose'        => 'Demo produk cloud storage & backup enterprise',
                'phone'          => '08156001122',
                'check_in_at'    => now()->subDay()->setHour(10)->setMinute(30),
                'check_out_at'   => now()->subDay()->setHour(12)->setMinute(0),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(0),
            ],
            [
                'name'           => 'Haris Fadillah',
                'institution'    => 'BPJS Ketenagakerjaan',
                'purpose'        => 'Verifikasi data kepesertaan karyawan baru',
                'phone'          => '08213344556',
                'check_in_at'    => now()->subDay()->setHour(13)->setMinute(0),
                'check_out_at'   => now()->subDay()->setHour(14)->setMinute(20),
                'checkout_method'=> 'receptionist',
                'checkout_by_id' => $receptionist?->id,
                'status'         => 'checked_out',
                'host'           => $staff->get(1),
                'department'     => 'HR & GA',
            ],
            [
                'name'           => 'Siti Nurbaya, S.H',
                'institution'    => 'Kantor Notaris & PPAT Siti Nurbaya',
                'purpose'        => 'Penandatanganan akta perubahan AD/ART perusahaan',
                'phone'          => null,
                'check_in_at'    => now()->subDay()->setHour(14)->setMinute(0),
                'check_out_at'   => now()->subDay()->setHour(16)->setMinute(0),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(6),
            ],

            // ── 2 HARI LALU ───────────────────────────────────────────────
            [
                'name'           => 'Yudha Pratama',
                'institution'    => 'PT. Mitra Logistik Indonesia',
                'purpose'        => 'Negosiasi tarif pengiriman & layanan last-mile delivery',
                'phone'          => '08765432109',
                'check_in_at'    => now()->subDays(2)->setHour(9)->setMinute(30),
                'check_out_at'   => now()->subDays(2)->setHour(11)->setMinute(0),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(7),
            ],
            [
                'name'           => 'Dr. Lina Wulandari',
                'institution'    => 'Klinik Kesehatan Kerja Medika Prima',
                'purpose'        => 'Sosialisasi program medical check-up karyawan tahunan',
                'phone'          => '08112223334',
                'check_in_at'    => now()->subDays(2)->setHour(11)->setMinute(0),
                'check_out_at'   => now()->subDays(2)->setHour(12)->setMinute(30),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(1),
            ],
            [
                'name'           => 'Agus Setiawan',
                'institution'    => 'Dinas Lingkungan Hidup Kota',
                'purpose'        => 'Inspeksi pengelolaan limbah elektronik dan B3',
                'phone'          => null,
                'check_in_at'    => now()->subDays(2)->setHour(14)->setMinute(0),
                'check_out_at'   => now()->subDays(2)->setHour(15)->setMinute(45),
                'checkout_method'=> 'receptionist',
                'checkout_by_id' => $receptionist?->id,
                'status'         => 'checked_out',
                'host'           => $staff->get(4),
                'department'     => 'IT & Operations',
            ],

            // ── 3 HARI LALU ───────────────────────────────────────────────
            [
                'name'           => 'Farida Nurhayati, M.Pd',
                'institution'    => 'Lembaga Pelatihan SDM Profesional',
                'purpose'        => 'Presentasi program pelatihan leadership & soft skill',
                'phone'          => '08987654321',
                'check_in_at'    => now()->subDays(3)->setHour(10)->setMinute(0),
                'check_out_at'   => now()->subDays(3)->setHour(11)->setMinute(30),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(1),
            ],
            [
                'name'           => 'Rizki Aditya',
                'institution'    => 'Startup Fintech PayNow',
                'purpose'        => 'Pitching integrasi sistem payroll dengan platform PayNow',
                'phone'          => '08119900887',
                'check_in_at'    => now()->subDays(3)->setHour(13)->setMinute(30),
                'check_out_at'   => now()->subDays(3)->setHour(14)->setMinute(45),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(3),
            ],
            [
                'name'           => 'Intan Permatasari',
                'institution'    => 'PT. Global Advertising Indonesia',
                'purpose'        => 'Presentasi konsep kampanye digital marketing Q4 2026',
                'phone'          => '08556677889',
                'check_in_at'    => now()->subDays(3)->setHour(15)->setMinute(0),
                'check_out_at'   => now()->subDays(3)->setHour(16)->setMinute(30),
                'checkout_method'=> 'self',
                'status'         => 'checked_out',
                'host'           => $staff->get(6),
            ],

            // ── AUTO-CHECKOUT (terlambat checkout) ───────────────────────
            [
                'name'           => 'Wahyu Nugroho',
                'institution'    => 'PT. Infrastruktur Nusa Raya',
                'purpose'        => 'Inspeksi jaringan fiber optic lantai 3 & server room',
                'phone'          => null,
                'check_in_at'    => now()->subDays(4)->setHour(14)->setMinute(30),
                'check_out_at'   => now()->subDays(4)->endOfDay()->setHour(0)->setMinute(0),
                'checkout_method'=> 'auto',
                'status'         => 'checked_out',
                'host'           => $staff->get(4),
                'notes'          => '[Auto-checkout: Melewati batas waktu 24:00]',
            ],
        ];

        foreach ($sampleVisitors as $data) {
            $visitCode = Visitor::generateVisitCode();

            $visitor = Visitor::create([
                'visit_code'      => $visitCode,
                'name'            => $data['name'],
                'institution'     => $data['institution'] ?? null,
                'purpose'         => $data['purpose'],
                'phone'           => $data['phone'] ?? null,
                'host_id'         => $data['host']?->id ?? null,
                'department'      => $data['department'] ?? null,
                'check_in_at'     => $data['check_in_at'],
                'check_out_at'    => $data['check_out_at'] ?? null,
                'checkout_method' => $data['checkout_method'] ?? null,
                'checkout_by'     => $data['checkout_by_id'] ?? null,
                'status'          => $data['status'],
                'notes'           => $data['notes'] ?? null,
            ]);

            // Log check-in
            ActivityLog::create([
                'visitor_id'   => $visitor->id,
                'action'       => 'check_in',
                'performed_by' => null,
                'note'         => 'Check-in via Kiosk (data uji coba)',
                'created_at'   => $data['check_in_at'],
            ]);

            // Log checkout jika sudah checkout
            if ($visitor->status === 'checked_out' && $visitor->check_out_at) {
                $action = $data['checkout_method'] === 'auto' ? 'auto_checkout' : 'check_out';
                ActivityLog::create([
                    'visitor_id'   => $visitor->id,
                    'action'       => $action,
                    'performed_by' => $data['checkout_by_id'] ?? null,
                    'note'         => match($data['checkout_method']) {
                        'self'         => 'Self-checkout mandiri via Kiosk',
                        'receptionist' => 'Checkout manual oleh resepsionis',
                        'auto'         => 'Auto-checkout otomatis sistem jam 00:00',
                        default        => null,
                    },
                    'created_at'   => $data['check_out_at'],
                ]);
            }
        }
    }
}
