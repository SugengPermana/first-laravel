<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
            [
                "judul" => "pemrograman php",
                "pengarang" => "riki",
                "tahun_terbit" => 2020,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "judul" => "pemrograman java",
                "pengarang" => "nasya",
                "tahun_terbit" => 2026,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "judul" => "pemograman bahasa python",
                "pengarang" => "sugeng",
                "tahun_terbit" => 2020,
                "created_at" => now(),
                "updated_at" => now()
            ]


        ];
        DB::table("buku")->insert($buku);
    }
}
