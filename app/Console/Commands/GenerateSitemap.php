<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\User;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate-sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the sitemap for the website';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sitemap = Sitemap::create();

        $locales = ['en', 'tc'];

        /*
        |--------------------------------------------------------------------------
        | Static Pages
        |--------------------------------------------------------------------------
        */
        foreach ($locales as $locale) {

            $prefix = $locale === 'tc' ? '' : "/{$locale}";

            $sitemap->add(
                Url::create($prefix ?: '/')
                    ->setPriority(1.0)
                    ->setChangeFrequency('daily')
            );

            $staticPages = [
                'institutions',
                'about-us',
                'partner-with-us',
                'privacy-policy',
                'terms-of-use',
            ];

            foreach ($staticPages as $page) {
                $sitemap->add(
                    Url::create($prefix . '/' . $page)
                        ->setChangeFrequency('monthly')
                        ->setPriority(0.7)
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Vendor Pages (Dynamic)
        |--------------------------------------------------------------------------
        */
        User::select('username', 'updated_at')->chunk(200, function ($vendors) use ($sitemap, $locales) {

            foreach ($vendors as $vendor) {
                foreach ($locales as $locale) {

                    $prefix = $locale === 'tc' ? '' : "/{$locale}";

                    $sitemap->add(
                        Url::create($prefix . '/institutions/' . $vendor->username)
                            ->setLastModificationDate($vendor->updated_at)
                            ->setChangeFrequency('weekly')
                            ->setPriority(0.8)
                    );
                }
            }
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully');
    }
}
