<?php

namespace Database\Seeders;

use App\Models\CatatanHarian;
use App\Models\Kategori;
use App\Models\Kurikulum;
use App\Models\User;
use Database\Factories\KurikulumFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        Kategori::factory()->create([
            'nama'=>'Pekerjaan',
            'user_id'=>$user->id
        ]);
        Kategori::factory()->create([
            'nama'=>'Olahraga',
            'user_id'=>$user->id
        ]);
        Kategori::factory()->create([
            'nama'=>'Masakan',
            'user_id'=>$user->id
        ]);
        Kategori::factory()->create([
            'nama'=>'Ilmu',
            'user_id'=>$user->id
        ]);
        CatatanHarian::factory(100)->create([
            'user_id'=>$user->id
        ]);
    }
}
