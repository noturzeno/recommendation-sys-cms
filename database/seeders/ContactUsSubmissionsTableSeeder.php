<?php

namespace Database\Seeders;

use App\Models\ContactUsSubmission;
use Illuminate\Database\Seeder;

class ContactUsSubmissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactUsSubmission::factory()->count(10)->create();
    }
}
