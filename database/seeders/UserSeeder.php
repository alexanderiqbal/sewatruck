<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        DB::table('user')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'nama_pengguna' => 'Admin',
                'email' => $faker->unique()->safeEmail,
                'jabatan' => 'admin',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'username' => 'owner',
                'password' => Hash::make('owner'),
                'nama_pengguna' => 'Direktur',
                'email' => $faker->unique()->safeEmail,
                'jabatan' => 'owner',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
