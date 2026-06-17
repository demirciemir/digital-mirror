<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name'          => 'Meta',
                'slug'          => 'meta',
                'primary_color' => '#1877F2',
                'logo_path'     => null,
            ],
            [
                'name'          => 'Alphabet (Google)',
                'slug'          => 'alphabet',
                'primary_color' => '#4285F4',
                'logo_path'     => null,
            ],
            [
                'name'          => 'ByteDance',
                'slug'          => 'bytedance',
                'primary_color' => '#010101',
                'logo_path'     => null,
            ],
            [
                'name'          => 'X Corp',
                'slug'          => 'x-corp',
                'primary_color' => '#000000',
                'logo_path'     => null,
            ],
        ];

        foreach ($companies as $company) {
            Company::firstOrCreate(['slug' => $company['slug']], $company);
        }
    }
}
