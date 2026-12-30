<?php

namespace Database\Seeders;

use App\Models\PracticeSite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@stikesnusantara.ac.id');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => env('ADMIN_NAME', 'admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
                'email_verified_at' => now(),
            ]
        );

        $sites = [
            [
                'name' => 'RSUD Dr. Soetomo',
                'study_program' => 'Profesi Ners',
                'facility_type' => 'Rumah Sakit',
                'city' => 'Kota Surabaya',
                'quota' => 24,
                'period_short' => 'Feb - Mei 2026',
                'period_full' => 'Februari - Mei 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'Ns. Hendra Wijaya, S.Kep., M.Kep. (0812-3450-8812)',
                'address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya',
                'search_keywords' => 'rsud dr. soetomo surabaya',
            ],
            [
                'name' => 'RSUD Dr. Saiful Anwar',
                'study_program' => 'S1 Keperawatan',
                'facility_type' => 'Rumah Sakit',
                'city' => 'Kota Malang',
                'quota' => 18,
                'period_short' => 'Mar - Jun 2026',
                'period_full' => 'Maret - Juni 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'Ns. Dwi Astuti, S.Kep., M.Kes. (0813-5521-4409)',
                'address' => 'Jl. Jaksa Agung Suprapto No. 2, Malang',
                'search_keywords' => 'rsud dr. saiful anwar malang',
            ],
            [
                'name' => 'Puskesmas Dinoyo',
                'study_program' => 'D3 Kebidanan',
                'facility_type' => 'Puskesmas',
                'city' => 'Kota Malang',
                'quota' => 12,
                'period_short' => 'Feb - Apr 2026',
                'period_full' => 'Februari - April 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'Bdn. Siti Aminah, S.Tr.Keb. (0815-7789-2104)',
                'address' => 'Jl. Keramik No. 2, Lowokwaru, Malang',
                'search_keywords' => 'puskesmas dinoyo malang',
            ],
            [
                'name' => 'Apotek Kimia Farma Darmo',
                'study_program' => 'S1 Farmasi',
                'facility_type' => 'Apotek',
                'city' => 'Kota Surabaya',
                'quota' => 8,
                'period_short' => 'Apr - Jun 2026',
                'period_full' => 'April - Juni 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'apt. Rina Pratiwi, S.Farm. (0812-9012-3381)',
                'address' => 'Jl. Raya Darmo No. 2-4, Surabaya',
                'search_keywords' => 'apotek kimia farma darmo surabaya',
            ],
            [
                'name' => 'Klinik Bersalin Husada',
                'study_program' => 'D3 Kebidanan',
                'facility_type' => 'Klinik',
                'city' => 'Kab. Sidoarjo',
                'quota' => 10,
                'period_short' => 'Mar - Mei 2026',
                'period_full' => 'Maret - Mei 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'Bdn. Nurul Hidayah, S.Keb. (0818-4421-0092)',
                'address' => 'Jl. Ahmad Yani No. 45, Sidoarjo',
                'search_keywords' => 'klinik bersalin husada sidoarjo',
            ],
            [
                'name' => 'Puskesmas Jagir',
                'study_program' => 'S1 Keperawatan',
                'facility_type' => 'Puskesmas',
                'city' => 'Kota Surabaya',
                'quota' => 16,
                'period_short' => 'Feb - Apr 2026',
                'period_full' => 'Februari - April 2026',
                'mou_status' => 'MoU Aktif',
                'ci_contact' => 'Ns. Bambang Santoso, S.Kep. (0812-6670-1123)',
                'address' => 'Jl. Bendul Merisi No. 1, Wonocolo, Surabaya',
                'search_keywords' => 'puskesmas jagir surabaya',
            ],
        ];

        foreach ($sites as $site) {
            PracticeSite::updateOrCreate(
                [
                    'name' => $site['name'],
                    'study_program' => $site['study_program'],
                ],
                $site
            );
        }
    }
}
