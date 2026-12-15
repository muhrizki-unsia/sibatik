<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const CATEGORIES = [
        'Komputer dan Laptop',
        'Printer dan Scanner',
        'Proyektor dan Perangkat Presentasi',
        'Jaringan dan Internet',
        'Aplikasi dan Akun',
        'Lainnya',
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
