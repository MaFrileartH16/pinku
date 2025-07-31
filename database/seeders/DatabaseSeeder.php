<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    User::factory()->admin()->create([
      'name' => 'Admin',
      'email' => 'admin@pinku.id',
      'password' => bcrypt('admin@pinku.id'),
    ]);

    User::factory()->create([
      'name' => 'Petugas',
      'email' => 'petugas@pinku.id',
      'role' => 'petugas',
      'password' => bcrypt('petugas@pinku.id'),
    ]);

    User::factory()->create([
      'name' => 'Mahasiswa',
      'email' => 'mahasiswa@pinku.id',
      'role' => 'mahasiswa',
      'password' => bcrypt('mahasiswa@pinku.id'),
    ]);

    // // Petugas dan Mahasiswa random
    // User::factory(10)->create();

    // $this->call([
    //     LoanSeeder::class,
    // ]);
  }
}
