<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories=['Web developement','Artificial Intelligence','Mobile App','UI/UX design'];
        foreach($categories as $category){
            \App\Models\Category::create(['name' => $category]);
        }
    }
}
