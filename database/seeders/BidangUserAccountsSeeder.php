<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BidangUserAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Membuat 1 akun pengguna untuk setiap Bidang (1 Akun = 1 Bidang).
     */
    public function run(): void
    {
        // 1. Dapatkan role Pengurus Bidang
        $bidangRole = Role::firstOrCreate(
            ['slug' => 'pengurus-bidang'],
            [
                'name' => 'Pengurus Bidang',
                'description' => 'Akses pengisian dan pengelolaan program kerja, kegiatan, dan monev khusus bidangnya sendiri',
                'is_system' => false,
            ]
        );

        // 2. Pemetaan nama bersih dan email untuk 16 Bidang Kwarda Jabar
        $bidangAccountMap = [
            'Organisasi Kelembagaan' => [
                'email' => 'bidang.orgakum@pramukajabar.id',
                'name' => 'Pengurus Bidang Organisasi Kelembagaan',
            ],
            'Pembinaan Anggota Muda dan Dewan Kerja Daerah' => [
                'email' => 'bidang.binamuda@pramukajabar.id',
                'name' => 'Pengurus Bidang Binamuda & DKD',
            ],
            'Bidang Pembinaan Anggota Dewasa (BINAWASA)' => [
                'email' => 'bidang.binawasa@pramukajabar.id',
                'name' => 'Pengurus Bidang Binawasa',
            ],
            'Bidang Pengabdian Masyarakat, Tanggap Bencana, dan Lingkungan Hidup' => [
                'email' => 'bidang.abdimas@pramukajabar.id',
                'name' => 'Pengurus Bidang Abdimasgana & LH',
            ],
            'Bidang Hubungan Masyarakat dan Informatika (Huminfo)' => [
                'email' => 'bidang.huminfo@pramukajabar.id',
                'name' => 'Pengurus Bidang Huminfo',
            ],
            'Bidang Usaha, Sarana dan Prasarana (Sarpras)' => [
                'email' => 'bidang.sarpras@pramukajabar.id',
                'name' => 'Pengurus Bidang Usaha & Sarpras',
            ],
            'Bidang Perencanaan dan Pengembangan (Renbang)' => [
                'email' => 'bidang.renbang@pramukajabar.id',
                'name' => 'Pengurus Bidang Renbang',
            ],
            'Pusat Penelitian dan Pengembangan Daerah (Puslitbangda)' => [
                'email' => 'bidang.puslitbangda@pramukajabar.id',
                'name' => 'Pengurus Puslitbangda',
            ],
            'Kerjasama dan Kemitraan' => [
                'email' => 'bidang.kerjasama@pramukajabar.id',
                'name' => 'Pengurus Kerjasama & Kemitraan',
            ],
            'Kehumasan, Komunikasi dan Digital (KOMDIGI)' => [
                'email' => 'bidang.komdigi@pramukajabar.id',
                'name' => 'Pengurus Komunikasi & Digital (Komdigi)',
            ],
            'Satuan Karya, Satuan Komunitas dan Gugus Darma' => [
                'email' => 'bidang.saka@pramukajabar.id',
                'name' => 'Pengurus Saka, Sako & Gugus Darma',
            ],
            'Bidang Mental Spiritual dan Budaya' => [
                'email' => 'bidang.mentalspiritual@pramukajabar.id',
                'name' => 'Pengurus Bidang Mental Spiritual & Budaya',
            ],
            'Bidang Wawasan Kebangsaan dan Bela Negara' => [
                'email' => 'bidang.wasbang@pramukajabar.id',
                'name' => 'Pengurus Bidang Wawasan Kebangsaan & Bela Negara',
            ],
            'Aset dan Sarana Prasarana' => [
                'email' => 'bidang.aset@pramukajabar.id',
                'name' => 'Pengurus Pengelolaan Aset & Sarana',
            ],
            'Bidang Kewirausahaan, Koperasi dan Ekonomi Kreatif' => [
                'email' => 'bidang.kewirausahaan@pramukajabar.id',
                'name' => 'Pengurus Kewirausahaan, Koperasi & Ekraf',
            ],
            'Sekretariat Kwarda' => [
                'email' => 'bidang.sekretariat@pramukajabar.id',
                'name' => 'Pengurus Sekretariat Kwarda',
            ],
        ];

        // 3. Ambil semua bidang di database
        $bidangs = Bidang::all();

        if ($bidangs->isEmpty()) {
            $this->command?->warn('Tidak ada data bidang ditemukan di database.');

            return;
        }

        $createdCount = 0;

        foreach ($bidangs as $bidang) {
            $matched = null;

            // Cari kecocokan nama bidang
            foreach ($bidangAccountMap as $keyName => $meta) {
                if (strcasecmp(trim($bidang->name), trim($keyName)) === 0 || str_contains(strtolower($bidang->name), strtolower($keyName))) {
                    $matched = $meta;
                    break;
                }
            }

            if ($matched) {
                $email = $matched['email'];
                $fullName = $matched['name'];
            } else {
                $slug = Str::slug($bidang->name);
                $email = "bidang.{$slug}@pramukajabar.id";
                $fullName = "Pengurus {$bidang->name}";
            }

            // Buat atau perbarui akun pengguna
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $fullName,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'remember_token' => Str::random(10),
                ]
            );

            // Pasang peran Pengurus Bidang
            $user->roles()->sync([$bidangRole->id]);

            // Isolasi hak akses: HANYA pasang 1 bidang ini ke akun tersebut
            $user->bidangs()->sync([$bidang->id]);

            $createdCount++;
            $this->command?->info("Akun Bidang Disiapkan: [{$bidang->name}] -> {$user->email} (Password: password)");
        }

        $this->command?->info("Total {$createdCount} akun bidang berhasil disiapkan secara terisolasi (1 Akun 1 Bidang).");
    }
}
