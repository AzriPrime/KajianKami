<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Tafsir', 'Hadis', 'Fikih', 'Akhlak'] as $name) {
            $slug = str($name)->slug()->toString();
            if (! Category::where('slug', $slug)->exists()) {
                (new Category())->forceFill([
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                ])->save();
            }
        }
    }
}
