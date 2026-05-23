<?php

namespace App\Console\Commands;

use App\Models\CmsPage;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class PublishScheduledPages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cms:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically publish CMS pages that are scheduled to be published';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for scheduled pages to publish...');

        $now = Carbon::now();

        // Find pages that are scheduled to be published (published_at <= now and status is draft)
        // Using the model scope for cleaner code and better readability
        $scheduledPages = CmsPage::readyToPublish()->get();

        if ($scheduledPages->isEmpty()) {
            $this->info('No scheduled pages to publish.');

            return 0;
        }

        $publishedCount = 0;

        foreach ($scheduledPages as $page) {
            try {
                $page->update([
                    'status' => 'published',
                    'published_at' => $now, // Update to actual publish time
                ]);

                $publishedCount++;
                $this->info("Published page: {$page->title} (ID: {$page->id}, Slug: {$page->slug})");
            } catch (\Exception $e) {
                $this->error("Failed to publish page {$page->id}: {$e->getMessage()}");
            }
        }

        $this->info("Successfully published {$publishedCount} page(s).");

        return 0;
    }
}
