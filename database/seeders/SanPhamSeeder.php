<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SanPhamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('san_phams')->insert([
        ['ten_san_pham' => 'iPhone', 'gia' => 20000, 'danh_muc_id' => 1],
        ['ten_san_pham' => 'Macbook', 'gia' => 30000, 'danh_muc_id' => 2],
]);
    }
}
