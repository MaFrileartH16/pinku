<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    protected $model = Loan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::where('role', 'mahasiswa')->inRandomOrder()->first()->id,
            'book_title' => fake()->sentence(3),
            'status' => fake()->randomElement(['waiting', 'accepted', 'rejected']),
            'signature_path' => 'signatures/fake-signature.png',
            'pdf_path' => 'pdfs/fake-loan.pdf',
            'qr_code_path' => 'qrcodes/fake-qr.png',
        ];
    }
}
