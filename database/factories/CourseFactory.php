<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lecturer_id' => Lecturer::inRandomOrder()->value('id'),
            'kode_mk' => fake()->unique()->bothify('MK-###'),
            'nama_mk' => fake()->randomElement([
                'Pemrograman Web 2',
                'Jaringan Komputer',
                'Aljabar Linear',
                'Kecerdasan Buatan',
                'Basis Data',
                'Komputer Grafis',
                'Interaksi Manusia dan Komputer',
            ]),
            'sks' => fake()->randomElement([2, 3, 4]),
            'semester' => fake()->numberBetween(1, 8),
            'kelas' => fake()->randomElement(['T', 'S', 'TI', 'PTI', 'BD']),
            'deskripsi' => fake()->sentence(),
        ];
    }
}