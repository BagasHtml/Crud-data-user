<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class dataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "id" => 1,
                "nama" => "Bagas",
                "umur" => 17,
                "alamat" => "bekasi",
                "no_telp" => "081321720348"
            ],
            [
                "id" => 2,
                "nama" => "Agus",
                "umur" => 18,
                "alamat" => "bekasi",
                "no_telp" => "084251720348"
            ]
        ];
        DB::table('table_data')->insert($data);
    }
}
