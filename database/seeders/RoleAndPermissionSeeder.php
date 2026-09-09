<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanOutcome;
use App\Models\KegiatanOutput;
use App\Models\Permission;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Permissions grouped by Module and Sub-Module (Granular CRUD)
        $permissions = [
            // Dashboard Utama
            [
                'name' => 'Akses Dashboard Utama',
                'slug' => 'dashboard.view',
                'module' => 'Dashboard Utama',
                'description' => 'Melihat ringkasan statistik dan ringkasan data sistem',
            ],
            [
                'name' => 'Akses Dashboard Eksekutif & Peta',
                'slug' => 'dashboard.eksekutif.view',
                'module' => 'Dashboard Utama',
                'description' => 'Melihat dashboard eksekutif rekapitulasi, peta Jawa Barat, dan indikator kinerja',
            ],

            // Modul Perencanaan: Ringkasan Perencanaan
            [
                'name' => 'Akses Modul Perencanaan',
                'slug' => 'perencanaan.view',
                'module' => 'Perencanaan: Ringkasan',
                'description' => 'Melihat ringkasan perencanaan dan daftar program kerja bidang',
            ],

            // Modul Perencanaan: Periode Perencanaan (CRUD)
            [
                'name' => 'Lihat Periode Perencanaan',
                'slug' => 'perencanaan.periode.view',
                'module' => 'Perencanaan: Periode Perencanaan',
                'description' => 'Melihat daftar dan status periode tahun perencanaan',
            ],
            [
                'name' => 'Tambah Periode Perencanaan',
                'slug' => 'perencanaan.periode.create',
                'module' => 'Perencanaan: Periode Perencanaan',
                'description' => 'Membuat periode tahun perencanaan baru (Renja/Renstra)',
            ],
            [
                'name' => 'Ubah Periode Perencanaan',
                'slug' => 'perencanaan.periode.edit',
                'module' => 'Perencanaan: Periode Perencanaan',
                'description' => 'Mengubah nama tahun dan status aktif periode perencanaan',
            ],
            [
                'name' => 'Hapus Periode Perencanaan',
                'slug' => 'perencanaan.periode.delete',
                'module' => 'Perencanaan: Periode Perencanaan',
                'description' => 'Menghapus data periode perencanaan',
            ],

            // Modul Perencanaan: Bidang Pelaksana (CRUD)
            [
                'name' => 'Lihat Bidang Pelaksana',
                'slug' => 'perencanaan.bidang.view',
                'module' => 'Perencanaan: Bidang Pelaksana',
                'description' => 'Melihat daftar bidang kerja dan daftar penanggung jawabnya',
            ],
            [
                'name' => 'Tambah Bidang Pelaksana',
                'slug' => 'perencanaan.bidang.create',
                'module' => 'Perencanaan: Bidang Pelaksana',
                'description' => 'Menambah bidang kerja pelaksana baru',
            ],
            [
                'name' => 'Ubah Bidang Pelaksana',
                'slug' => 'perencanaan.bidang.edit',
                'module' => 'Perencanaan: Bidang Pelaksana',
                'description' => 'Mengubah data bidang dan menugaskan akun pengurus bidang',
            ],
            [
                'name' => 'Hapus Bidang Pelaksana',
                'slug' => 'perencanaan.bidang.delete',
                'module' => 'Perencanaan: Bidang Pelaksana',
                'description' => 'Menghapus bidang pelaksana dari sistem',
            ],

            // Modul Perencanaan: Program Kerja (CRUD)
            [
                'name' => 'Lihat Program Kerja',
                'slug' => 'perencanaan.program.view',
                'module' => 'Perencanaan: Program Kerja',
                'description' => 'Melihat daftar program kerja, rincian, dan berkas TOR/proposal',
            ],
            [
                'name' => 'Tambah Program Kerja',
                'slug' => 'perencanaan.program.create',
                'module' => 'Perencanaan: Program Kerja',
                'description' => 'Membuat program kerja baru untuk bidang',
            ],
            [
                'name' => 'Ubah Program Kerja',
                'slug' => 'perencanaan.program.edit',
                'module' => 'Perencanaan: Program Kerja',
                'description' => 'Mengubah nama, deskripsi, PIC, dan berkas TOR program kerja',
            ],
            [
                'name' => 'Hapus Program Kerja',
                'slug' => 'perencanaan.program.delete',
                'module' => 'Perencanaan: Program Kerja',
                'description' => 'Menghapus program kerja dari sistem',
            ],

            // Modul Perencanaan: Rincian Kegiatan & Anggaran (CRUD)
            [
                'name' => 'Lihat Rincian Kegiatan',
                'slug' => 'perencanaan.kegiatan.view',
                'module' => 'Perencanaan: Kegiatan & Anggaran',
                'description' => 'Melihat detail kegiatan, jadwal, lokasi, dan alokasi anggaran',
            ],
            [
                'name' => 'Tambah Kegiatan Baru',
                'slug' => 'perencanaan.kegiatan.create',
                'module' => 'Perencanaan: Kegiatan & Anggaran',
                'description' => 'Menambahkan rincian kegiatan baru di bawah program kerja',
            ],
            [
                'name' => 'Ubah Rincian Kegiatan',
                'slug' => 'perencanaan.kegiatan.edit',
                'module' => 'Perencanaan: Kegiatan & Anggaran',
                'description' => 'Mengubah data kegiatan, anggaran usulan/NPHD, TOR, dan target capaian',
            ],
            [
                'name' => 'Hapus Rincian Kegiatan',
                'slug' => 'perencanaan.kegiatan.delete',
                'module' => 'Perencanaan: Kegiatan & Anggaran',
                'description' => 'Menghapus rincian kegiatan dari program kerja',
            ],

            // Modul Perencanaan: Rekapitulasi Matriks (Pimpinan & Renbang)
            [
                'name' => 'Lihat Rekap Perencanaan',
                'slug' => 'perencanaan.rekap.view',
                'module' => 'Perencanaan: Rekapitulasi',
                'description' => 'Melihat tabel rekapitulasi perencanaan kerja dan anggaran seluruh bidang (khusus Pimpinan dan Renbang)',
            ],

            // Manajemen Sistem: Peran (CRUD)
            [
                'name' => 'Lihat Peran (Role)',
                'slug' => 'roles.view',
                'module' => 'Manajemen Sistem: Peran',
                'description' => 'Melihat daftar peran dan rincian izin aksesnya',
            ],
            [
                'name' => 'Tambah Peran (Role)',
                'slug' => 'roles.create',
                'module' => 'Manajemen Sistem: Peran',
                'description' => 'Membuat peran baru dengan nama bebas dan mengatur checklist hak akses',
            ],
            [
                'name' => 'Ubah Peran (Role)',
                'slug' => 'roles.edit',
                'module' => 'Manajemen Sistem: Peran',
                'description' => 'Mengubah nama peran dan memperbarui izin akses fitur yang dicentang',
            ],
            [
                'name' => 'Hapus Peran (Role)',
                'slug' => 'roles.delete',
                'module' => 'Manajemen Sistem: Peran',
                'description' => 'Menghapus peran kustom dari sistem',
            ],

            // Manajemen Sistem: Pengguna (CRUD)
            [
                'name' => 'Lihat Pengguna (User)',
                'slug' => 'users.view',
                'module' => 'Manajemen Sistem: Pengguna',
                'description' => 'Melihat daftar akun pengguna sistem dan peran aktifnya',
            ],
            [
                'name' => 'Tambah Pengguna (User)',
                'slug' => 'users.create',
                'module' => 'Manajemen Sistem: Pengguna',
                'description' => 'Menambah akun pengguna baru dan menetapkan perannya',
            ],
            [
                'name' => 'Ubah Pengguna (User)',
                'slug' => 'users.edit',
                'module' => 'Manajemen Sistem: Pengguna',
                'description' => 'Mengubah data profil akun, kata sandi, dan penugasan peran',
            ],
            [
                'name' => 'Hapus Pengguna (User)',
                'slug' => 'users.delete',
                'module' => 'Manajemen Sistem: Pengguna',
                'description' => 'Menghapus akun pengguna dari sistem',
            ],
        ];

        // Delete obsolete permissions no longer in list
        Permission::whereNotIn('slug', array_column($permissions, 'slug'))->delete();

        $createdPermissions = [];
        foreach ($permissions as $perm) {
            $createdPermissions[$perm['slug']] = Permission::updateOrCreate(
                ['slug' => $perm['slug']],
                [
                    'name' => $perm['name'],
                    'module' => $perm['module'],
                    'description' => $perm['description'],
                ]
            );
        }

        // 2. Seed Default Roles
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Administrator',
                'description' => 'Pengelola sistem dengan akses penuh ke seluruh fitur dan pengaturan peran',
                'is_system' => true,
            ]
        );
        $adminRole->permissions()->sync(collect($createdPermissions)->pluck('id'));

        $pimpinanRole = Role::updateOrCreate(
            ['slug' => 'pimpinan-kwarda'],
            [
                'name' => 'Pimpinan Kwarda',
                'description' => 'Akses monitoring dan melihat perencanaan seluruh bidang di Kwarda Jawa Barat',
                'is_system' => false,
            ]
        );
        $pimpinanRole->permissions()->sync([
            $createdPermissions['dashboard.view']->id,
            $createdPermissions['dashboard.eksekutif.view']->id,
            $createdPermissions['perencanaan.view']->id,
            $createdPermissions['perencanaan.periode.view']->id,
            $createdPermissions['perencanaan.bidang.view']->id,
            $createdPermissions['perencanaan.program.view']->id,
            $createdPermissions['perencanaan.kegiatan.view']->id,
            $createdPermissions['perencanaan.rekap.view']->id,
        ]);

        $renbangRole = Role::updateOrCreate(
            ['slug' => 'staf-renbang'],
            [
                'name' => 'Staf Renbang',
                'description' => 'Pengelola operasional perencanaan dan data program kerja kwartir',
                'is_system' => false,
            ]
        );
        $renbangRole->permissions()->sync([
            $createdPermissions['dashboard.view']->id,
            $createdPermissions['perencanaan.view']->id,
            $createdPermissions['perencanaan.periode.view']->id,
            $createdPermissions['perencanaan.periode.create']->id,
            $createdPermissions['perencanaan.periode.edit']->id,
            $createdPermissions['perencanaan.periode.delete']->id,
            $createdPermissions['perencanaan.bidang.view']->id,
            $createdPermissions['perencanaan.bidang.create']->id,
            $createdPermissions['perencanaan.bidang.edit']->id,
            $createdPermissions['perencanaan.bidang.delete']->id,
            $createdPermissions['perencanaan.program.view']->id,
            $createdPermissions['perencanaan.program.create']->id,
            $createdPermissions['perencanaan.program.edit']->id,
            $createdPermissions['perencanaan.program.delete']->id,
            $createdPermissions['perencanaan.kegiatan.view']->id,
            $createdPermissions['perencanaan.kegiatan.create']->id,
            $createdPermissions['perencanaan.kegiatan.edit']->id,
            $createdPermissions['perencanaan.kegiatan.delete']->id,
            $createdPermissions['perencanaan.rekap.view']->id,
        ]);

        $bidangRole = Role::updateOrCreate(
            ['slug' => 'pengurus-bidang'],
            [
                'name' => 'Pengurus Bidang',
                'description' => 'Akses pengisian program kerja, kegiatan, dan anggaran khusus bidangnya sendiri',
                'is_system' => false,
            ]
        );
        $bidangRole->permissions()->sync([
            $createdPermissions['dashboard.view']->id,
            $createdPermissions['perencanaan.view']->id,
            $createdPermissions['perencanaan.program.view']->id,
            $createdPermissions['perencanaan.program.create']->id,
            $createdPermissions['perencanaan.program.edit']->id,
            $createdPermissions['perencanaan.program.delete']->id,
            $createdPermissions['perencanaan.kegiatan.view']->id,
            $createdPermissions['perencanaan.kegiatan.create']->id,
            $createdPermissions['perencanaan.kegiatan.edit']->id,
            $createdPermissions['perencanaan.kegiatan.delete']->id,
        ]);

        // 3. Seed Default Users
        $defaultUsers = [
            [
                'name' => 'Administrator Renbang',
                'email' => 'admin@pramukajabar.id',
                'role' => $adminRole,
            ],
            [
                'name' => 'Pimpinan Kwarda Jabar',
                'email' => 'pimpinan@pramukajabar.id',
                'role' => $pimpinanRole,
            ],
            [
                'name' => 'Staf Bidang Renbang',
                'email' => 'renbang@pramukajabar.id',
                'role' => $renbangRole,
            ],
            [
                'name' => 'Pengurus Bidang Kwarda',
                'email' => 'bidang@pramukajabar.id',
                'role' => $bidangRole,
            ],
        ];

        foreach ($defaultUsers as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'remember_token' => Str::random(10),
                ]
            );

            $user->roles()->sync([$userData['role']->id]);
        }

        // 4. Seed Planning Periods
        $renja2026 = PlanningPeriod::updateOrCreate(
            ['name' => 'Renja 2026'],
            [
                'start_year' => 2026,
                'end_year' => 2026,
                'status' => 'aktif',
                'description' => 'Rencana Kerja Tahunan Kwarda Jabar Tahun 2026',
                'is_active' => true,
            ]
        );

        PlanningPeriod::updateOrCreate(
            ['name' => 'Perencanaan 2026–2027'],
            [
                'start_year' => 2026,
                'end_year' => 2027,
                'status' => 'aktif',
                'description' => 'Perencanaan Program Kerja Dua Tahunan Kwartir Daerah Jawa Barat',
                'is_active' => true,
            ]
        );

        PlanningPeriod::updateOrCreate(
            ['name' => 'Renstra 2026–2030'],
            [
                'start_year' => 2026,
                'end_year' => 2030,
                'status' => 'draft',
                'description' => 'Rencana Strategis Kwartir Daerah Jawa Barat Periode 2026–2030',
                'is_active' => false,
            ]
        );

        // 5. Seed Bidang Kwarda Jabar
        $bidangData = [
            [
                'name' => 'Bidang Organisasi dan Hukum (Orgakum)',
                'code' => 'ORG',
                'description' => 'Pengelolaan kelembagaan kwartir, tata kelola gugus depan, dan regulasi kepramukaan',
            ],
            [
                'name' => 'Bidang Pembinaan Anggota Muda (Binamuda)',
                'code' => 'BM',
                'description' => 'Pembinaan dan pengembangan kegiatan Siaga, Penggalang, Penegak, dan Pandega',
            ],
            [
                'name' => 'Bidang Pembinaan Anggota Dewasa (Binawasa)',
                'code' => 'BW',
                'description' => 'Peningkatan kapasitas Pembina, Pelatih, Pamong, Instruktur, dan Pimpinan Saka',
            ],
            [
                'name' => 'Bidang Pengabdian Masyarakat dan Tanggap Bencana (Abdimasgana)',
                'code' => 'ABM',
                'description' => 'Bakti pramuka untuk masyarakat, Pramuka Peduli, aksi kemanusiaan dan penanggulangan bencana',
            ],
            [
                'name' => 'Bidang Hubungan Masyarakat dan Informatika (Huminfo)',
                'code' => 'HUM',
                'description' => 'Publikasi citra positif pramuka, kemitraan media, digitalisasi informasi kwartir',
            ],
            [
                'name' => 'Bidang Usaha, Sarana dan Prasarana (Sarpras)',
                'code' => 'SAR',
                'description' => 'Pengelolaan aset, bumi perkemahan, unit usaha, dan logistik penunjang kwartir',
            ],
            [
                'name' => 'Bidang Perencanaan dan Pengembangan (Renbang)',
                'code' => 'RENBANG',
                'description' => 'Penyusunan rencana strategis, monev program kerja, dan riset pengembangan kwartir',
            ],
        ];

        $createdBidangs = [];
        foreach ($bidangData as $b) {
            $createdBidangs[$b['code']] = Bidang::updateOrCreate(
                ['name' => $b['name']],
                [
                    'code' => $b['code'],
                    'description' => $b['description'],
                    'is_active' => true,
                ]
            );
        }

        // Assign Pengurus Bidang user to Bidang Binamuda
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->first();
        if ($bidangUser && isset($createdBidangs['BM'])) {
            $bidangUser->bidangs()->syncWithoutDetaching([$createdBidangs['BM']->id]);
        }

        // 6. Seed Sample Program, Kegiatan, Outputs, and Outcomes
        $sampleProgram = Program::updateOrCreate(
            [
                'planning_period_id' => $renja2026->id,
                'bidang_id' => $createdBidangs['BM']->id,
                'name' => 'Pengembangan Minat, Bakat, dan Karakter Kepemimpinan Pramuka Penegak & Pandega Jabar Juara',
            ],
            [
                'description' => 'Program peningkatan kapasitas dan keaktifan generasi muda penegak/pandega melalui kegiatan kompetisi dan perkemahan tingkat daerah.',
                'person_in_charge' => 'Kak Andi Wijaya (Waka Binamuda)',
                'status' => 'dalam_pengisian',
                'catatan_review' => null,
            ]
        );

        $kegiatan1 = Kegiatan::updateOrCreate(
            [
                'program_id' => $sampleProgram->id,
                'name' => 'Penyelenggaraan Raimuna Daerah Jawa Barat 2026',
            ],
            [
                'rencana_pelaksanaan' => 'Triwulan III (Juli 2026)',
                'bulan_pelaksanaan' => 'Juli',
                'tempat' => 'Bumi Perkemahan Letjen (Purn) Mashudi, Kiarapayung, Jatinangor',
                'target_peserta' => 3500,
                'anggaran_usulan' => 450000000,
                'anggaran_nphd' => 400000000,
                'keterangan_anggaran' => 'Bantuan hibah NPHD Pemprov Jabar sebesar Rp 400.000.000, sisa Rp 50.000.000 swadaya pendaftaran camp kit kontingen.',
            ]
        );

        KegiatanOutput::updateOrCreate(
            [
                'kegiatan_id' => $kegiatan1->id,
                'indikator' => 'Jumlah Pramuka Penegak & Pandega terdaftar dan aktif mengikuti seluruh zona giat',
            ],
            [
                'target' => 3500,
                'satuan' => 'Orang',
                'keterangan' => 'Terdiri dari utusan 27 Kwarcab se-Jawa Barat',
            ]
        );

        KegiatanOutput::updateOrCreate(
            [
                'kegiatan_id' => $kegiatan1->id,
                'indikator' => 'Jumlah Zona Edukasi, Inovasi Teknologi, dan Kewirausahaan Pemuda',
            ],
            [
                'target' => 8,
                'satuan' => 'Zona',
                'keterangan' => 'Bekerja sama dengan dinas teknis, BUMD, dan perguruan tinggi',
            ]
        );

        KegiatanOutcome::updateOrCreate(
            [
                'kegiatan_id' => $kegiatan1->id,
                'indikator' => 'Persentase peserta yang meraih sertifikat kompetensi kecakapan kepemimpinan dan wirausaha',
            ],
            [
                'deskripsi' => 'Meningkatnya kapasitas kemandirian, kepemimpinan, dan jejaring pemuda pramuka',
                'baseline' => 70,
                'target' => 92,
                'satuan' => '%',
            ]
        );
    }
}
