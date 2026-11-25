<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use DateTime;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rules\Date as RulesDate;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => User::factory(),
            "book_id" => Book::factory(),
            "loaned_at" => fake()->dateTimeBetween("-6 months"),
            "returned_at" => fake()->boolean(70) ? date("Y/m/d") : null,

        ];
    }
}
