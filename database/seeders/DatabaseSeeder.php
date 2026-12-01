<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! \Illuminate\Support\Facades\Schema::hasColumn('users', 'role')
            || ! \Illuminate\Support\Facades\Schema::hasColumn('climate_bulletins', 'category')) {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        }

        $adminEmail = 'staklim.merauke@bmkg.go.id';
        $adminUser = \App\Models\User::where('email', $adminEmail)->first()
            ?? \App\Models\User::where('email', 'staklim.merauke@gmail.com')->first();

        if (! $adminUser) {
            $adminUser = new \App\Models\User();
            $adminUser->password = \Illuminate\Support\Facades\Hash::make(
                (string) (env('ADMIN_INITIAL_PASSWORD') ?: \Illuminate\Support\Str::password(16))
            );
        } elseif (filled(env('ADMIN_INITIAL_PASSWORD'))) {
            $adminUser->password = \Illuminate\Support\Facades\Hash::make((string) env('ADMIN_INITIAL_PASSWORD'));
        }

        $adminUser->email = $adminEmail;
        $adminUser->name = 'Admin Stasiun Klimatologi Papua Selatan';
        $adminUser->forceFill(['role' => 'admin'])->save();

        $pentestEmail = 'pentest@bmkg.go.id';
        $pentestUser = \App\Models\User::where('email', $pentestEmail)->first();

        if (! $pentestUser) {
            $pentestUser = new \App\Models\User();
            $pentestUser->email = $pentestEmail;
            $pentestUser->password = \Illuminate\Support\Facades\Hash::make(
                (string) (env('PENTEST_INITIAL_PASSWORD') ?: \Illuminate\Support\Str::password(16))
            );
        } elseif (filled(env('PENTEST_INITIAL_PASSWORD'))) {
            $pentestUser->password = \Illuminate\Support\Facades\Hash::make((string) env('PENTEST_INITIAL_PASSWORD'));
        }

        $pentestUser->name = 'Akun Pentest BMKG (Non-Admin)';
        $pentestUser->forceFill(['role' => 'user'])->save();

        \App\Models\ClimateBulletin::updateOrCreate(
            ['edition' => 'Edisi November 2026', 'category' => 'iklim'],
            [
                'title' => 'Buletin Informasi Iklim Provinsi Papua Selatan',
                'category' => 'iklim',
                'release_date' => '2026-11-15',
                'description' => 'Publikasi resmi bulanan Stasiun Klimatologi Papua Selatan memuat analisis dinamika atmosfer (ENSO, IOD, MJO), evaluasi curah hujan dasarian dan bulanan Oktober 2026, monitoring hari tanpa hujan (HTH), prakiraan curah hujan dan sifat hujan 3 bulan ke depan (Desember 2026 - Februari 2027), serta rekomendasi iklim untuk sektor pertanian di Kabupaten Merauke, Boven Digoel, Mappi, dan Asmat.',
                'cover_image' => 'images/default-bulletin-cover.svg',
                'file_path' => null,
                'external_link' => 'https://staklim-papuaselatan.bmkg.go.id/storage/buletin-iklim-nov-2026.pdf',
                'page_count' => 28,
                'file_size' => '5.4 MB',
                'is_published' => true,
                'order' => 1,
            ]
        );

        \App\Models\ClimateBulletin::updateOrCreate(
            ['edition' => 'Edisi November 2026', 'category' => 'malaria'],
            [
                'title' => 'Buletin Iklim Lingkungan dan Peringatan Dini Malaria Provinsi Papua Selatan',
                'category' => 'malaria',
                'release_date' => '2026-11-20',
                'description' => 'Publikasi resmi hasil integrasi data pemantauan iklim dan peringatan dini kesehatan kerja sama Stasiun Klimatologi Papua Selatan dan Dinas Kesehatan. Memuat analisis komprehensif korelasi unsur iklim (suhu udara, curah hujan, dan kelembapan) terhadap potensi perkembangbiakan nyamuk Anopheles, model prediksi spasial kesesuaian iklim penularan vektor, analisis angka insiden (AI) malaria per 1.000 penduduk di Kabupaten Asmat, Boven Digoel, Mappi, dan Merauke, serta rekomendasi intervensi operasional surveilans epidemiologi.',
                'cover_image' => 'uploads/bulletins/covers/cover_buletin_malaria_november_2026.jpg',
                'file_path' => 'uploads/bulletins/files/buletin_1795569013_Buletin_Iklim_Lingkungan_dan_Peringatan_Dini_Malaria_Papua_Selatan_-_November_2026.docx.pdf',
                'external_link' => 'https://staklim-papuaselatan.bmkg.go.id/storage/buletin-siling-malaria-nov-2026.pdf',
                'page_count' => 20,
                'file_size' => '2.4 MB',
                'is_published' => true,
                'order' => 1,
            ]
        );

        \App\Models\ClimateBulletin::updateOrCreate(
            ['edition' => 'Edisi Oktober 2026', 'category' => 'iklim'],
            [
                'title' => 'Buletin Informasi Iklim Provinsi Papua Selatan',
                'category' => 'iklim',
                'release_date' => '2026-10-15',
                'description' => 'Memuat evaluasi puncak kemarau, transisi awal musim hujan, analisis sifat hujan Dasarian III September 2026, dan prospek agroklimat musim tanam rendengan di Merauke.',
                'cover_image' => 'images/default-bulletin-cover.svg',
                'file_path' => null,
                'external_link' => 'https://staklim-papuaselatan.bmkg.go.id/storage/buletin-iklim-okt-2026.pdf',
                'page_count' => 24,
                'file_size' => '4.8 MB',
                'is_published' => true,
                'order' => 2,
            ]
        );
    }
}
