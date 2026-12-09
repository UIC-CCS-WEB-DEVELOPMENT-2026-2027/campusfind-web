<?php
namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['Lost', 'Found']),
            'name' => fake()->randomElement([
                'Black Wallet',
                'Student ID',
                'Water Bottle',
                'Umbrella',
                'Wireless Earbuds',
                'Notebook',
                'Phone Charger',
                'Backpack',
            ]),
            'category' => fake()->randomElement([
                'Personal Belongings',
                'Electronics',
                'School Supplies',
                'Accessories',
            ]),
            'location' => fake()->randomElement([
                'Library',
                'Cafeteria',
                'Computer Laboratory',
                'Main Building',
                'Gymnasium',
                'Classroom',
            ]),
            'occurred_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'description' => fake()->sentence(12),
            'photo_path' => null,
            'status' => fake()->randomElement([
                'In review',
                'Approved',
                'Resolved',
            ]),
            'is_listed' => true,
        ];
    }
}
