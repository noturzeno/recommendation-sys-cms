<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class GenerateCategorySlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:generate-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for existing categories that don\'t have them';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating slugs for categories...');

        $categories = Category::whereNull('slug')->orWhere('slug', '')->get();

        if ($categories->isEmpty()) {
            $this->info('No categories found without slugs.');

            return;
        }

        $bar = $this->output->createProgressBar($categories->count());
        $bar->start();

        $updated = 0;

        foreach ($categories as $category) {
            $category->slug = $category->generateSlug();
            $category->save();
            $updated++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info("Successfully generated slugs for {$updated} categories.");

        return Command::SUCCESS;
    }
}
