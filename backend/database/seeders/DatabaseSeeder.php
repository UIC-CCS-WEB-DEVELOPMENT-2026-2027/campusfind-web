<?php
namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(5)->create()->each(function (User $user) {
            $user->reports()->saveMany(
                Report::factory(2)->make()
            );
        });
    }
}
