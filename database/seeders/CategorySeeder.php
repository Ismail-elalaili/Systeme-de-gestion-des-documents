<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Contrats', 'description' => 'Documents contractuels'],
            ['name' => 'Factures', 'description' => 'Factures et pieces comptables'],
            ['name' => 'Rapports', 'description' => 'Rapports administratifs'],
            ['name' => 'Courriers', 'description' => 'Courriers entrants et sortants'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}

