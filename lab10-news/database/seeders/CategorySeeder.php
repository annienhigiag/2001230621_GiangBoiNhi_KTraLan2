<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'ten' => 'Công nghệ', 'slug' => 'cong-nghe', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'ten' => 'Lập trình', 'slug' => 'lap-trinh', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'ten' => 'Trí tuệ nhân tạo', 'slug' => 'tri-tue-nhan-tao', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'ten' => 'Cơ sở dữ liệu', 'slug' => 'co-so-du-lieu', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
