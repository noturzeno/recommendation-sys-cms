<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Step 1: Create roles and permissions first
        $this->call(RolesAndPermissionsSeeder::class);

        // Step 1b: Default system toggles (maintenance + customer login methods)
        $this->call(SystemSettingsSeeder::class);

        // Step 2: Create locations before users (needed for random location assignment)
        $this->call(LocationsTableSeeder::class);

        // Step 3: Create users
        $this->call(UsersTableSeeder::class);

        // Step 4: Assign Spatie roles to users after they're created
        $this->call(AssignUserRolesSeeder::class);

        // Step 5: Call other existing seeders (BlogCategories before BlogPosts)
        $this->call([
            CmsTemplateSeeder::class,
            DiscountsTableSeeder::class,
            BlogCategoriesTableSeeder::class,
            BlogPostsTableSeeder::class,
            PopupsTableSeeder::class,
            ContactUsSubmissionsTableSeeder::class,
            ClickTrackingSeeder::class,
        ]);

        // Step 6: Category & shop structure (categories, groups, filter options, shops)
        $this->call([
            CategoriesTableSeeder::class,
            CategoryGroupsTableSeeder::class,
            CategoryFilterOptionsTableSeeder::class,
            ShopsTableSeeder::class,
        ]);

        // Step 7: Simple coupons (requires categories to be seeded first)
        $this->call(SimpleCouponsTableSeeder::class);
        $this->call(CouponListingFaqSectionsSeeder::class);
        $this->call(FaqPageSeeder::class);

        // Step 8: Ad placements (fixed slots for Google / custom display ads)
        $this->call(AdPlacementSeeder::class);
    }
}
