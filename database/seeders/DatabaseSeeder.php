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
      'email' => 'admin@sibuke.test',
      'password' => bcrypt('admin@sibuke.test'),
    ]);

    User::factory()->create([
      'name' => 'Petugas',
      'email' => 'petugas@sibuke.test',
      'role' => 'petugas',
      'password' => bcrypt('petugas@sibuke.test'),
    ]);

    User::factory()->create([
      'name' => 'Mahasiswa',
      'email' => 'mahasiswa@sibuke.test',
      'role' => 'mahasiswa',
      'password' => bcrypt('mahasiswa@sibuke.test'),
    ]);

    // // Petugas dan Mahasiswa random
    // User::factory(10)->create();

    // $this->call([
    //     LoanSeeder::class,
    // ]);
  }
}
