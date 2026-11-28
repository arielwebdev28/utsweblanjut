<?php

namespace Database\Seeders;

use App\Models\Member;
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
        Member::query()->firstOrCreate([
            'name' => 'Rizki Eka Prasetio',
        ], [
            'role' => 'Ketua tim',
            'description' => 'Membangun struktur tampilan dan memastikan seluruh alur penggunaan tetap konsisten.',
            'skills' => 'UI/UX, Frontend',
        ]);

        Member::query()->firstOrCreate([
            'name' => 'Andi Agus Salim',
        ], [
            'role' => 'Pengembang',
            'description' => 'Mengembangkan fitur interaktif dan menghubungkan tampilan dengan kebutuhan proyek.',
            'skills' => 'JavaScript, Laravel',
        ]);
    }
}
