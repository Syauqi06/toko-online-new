<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            'nama'=>'Administrator',
            'email'=>'admin@gmail.com',
            'role'=>'1',
            'status'=>1,
            'hp'=>'081297979757',
            'password'=>bcrypt('P@55word'),
        ]);
        User::create([
            'nama'=>'Syauqi',
            'email'=>'syauqi@gmail.com',
            'role'=>'0',
            'status'=>1,
            'hp'=>'085273939200',
            'password'=>bcrypt('5yauq1'),
        ]);

        Kategori::insert([
            ['nama_kategori' => 'Brownies'],
            ['nama_kategori' => 'Combro'],
            ['nama_kategori' => 'Dawet'],
            ['nama_kategori' => 'Mochi'],
            ['nama_kategori' => 'Wingko'],
        ]);
    }
}
