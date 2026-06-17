<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Sıra önemlidir: companies → categories → platforms (data points içinde) → inference rules
     */
    public function run(): void
    {
        // 1. Şirketler (platforms bağımlı)
        $this->call(CompanySeeder::class);

        // 2. Veri kategorileri
        $this->call(DataCategorySeeder::class);

        // 3. Platform + DataPoint + InferenceRule (JSON dosyalarından otomatik okur)
        $this->call(DataPointSeeder::class);

        // 4. Test kullanıcısı (zaten varsa atla)
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name'  => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}
