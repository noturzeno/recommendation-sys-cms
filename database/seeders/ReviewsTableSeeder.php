<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reviews seeder disabled - courses module removed
        // Reviews require courses, so this seeder is no longer functional
        $this->command->info('Reviews seeder skipped - courses module has been removed.');
    }
}
