<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CmsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $templates = [
            [
                'name' => 'Full Width Layout',
                'slug' => 'full-width-layout',
                'description' => 'A full-width page without sidebars.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sidebar Right',
                'slug' => 'sidebar-right',
                'description' => 'Main content with a right sidebar.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sidebar Left',
                'slug' => 'sidebar-left',
                'description' => 'Main content with a left sidebar.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Two Column',
                'slug' => 'two-column',
                'description' => 'Two column layout for balanced content.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Three Column',
                'slug' => 'three-column',
                'description' => 'Three column layout for complex content.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Insert or update templates, ensuring slugs are unique
        foreach ($templates as $templateData) {
            if (empty($templateData['slug'])) {
                $templateData['slug'] = Str::slug($templateData['name']);
            }

            // Check if template exists by name
            $existing = DB::table('cms_templates')->where('name', $templateData['name'])->first();
            $templateId = null;

            if ($existing) {
                // Update existing template, ensuring slug is set and unique
                $slug = $templateData['slug'];
                $baseSlug = $slug;
                $counter = 1;
                while (DB::table('cms_templates')->where('slug', $slug)->where('id', '!=', $existing->id)->exists()) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                DB::table('cms_templates')
                    ->where('id', $existing->id)
                    ->update([
                        'slug' => $slug,
                        'description' => $templateData['description'],
                        'updated_at' => $templateData['updated_at'],
                    ]);
                $templateId = $existing->id;
            } else {
                // Check if slug exists and make it unique
                $slug = $templateData['slug'];
                $baseSlug = $slug;
                $counter = 1;
                while (DB::table('cms_templates')->where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                $templateData['slug'] = $slug;
                $templateId = DB::table('cms_templates')->insertGetId($templateData);
            }

            // Seed blocks for this template based on template type
            $this->seedTemplateBlocks($templateId, $templateData['slug']);
        }
    }

    /**
     * Seed blocks for a specific template
     */
    private function seedTemplateBlocks(int $templateId, string $templateSlug): void
    {
        // Delete existing blocks first (to allow re-seeding)
        DB::table('cms_template_blocks')->where('template_id', $templateId)->delete();

        $blocks = $this->getBlocksForTemplate($templateSlug);
        $now = now();

        foreach ($blocks as $index => $block) {
            $blockData = [
                'template_id' => $templateId,
                'block_type' => $block['block_type'],
                'content' => json_encode($block['content']),
                'order' => $index,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // Add width column if it exists in the table
            if (Schema::hasColumn('cms_template_blocks', 'width')) {
                $blockData['width'] = $block['width'] ?? 'full';
            }

            DB::table('cms_template_blocks')->insert($blockData);
        }
    }

    /**
     * Get appropriate blocks for each template type
     */
    private function getBlocksForTemplate(string $templateSlug): array
    {
        $blocks = [
            'full-width-layout' => [
                [
                    'block_type' => 'hero_section',
                    'content' => [
                        'heading' => 'Welcome to Our Website',
                        'subheading' => 'A full-width layout perfect for showcasing your content',
                        'background_type' => 'color',
                        'background_color' => '#1f2937',
                        'background_image_url' => '',
                        'background_video_url' => '',
                        'overlay_color' => '#000000',
                        'overlay_opacity' => 0.3,
                        'alignment' => 'center',
                        'height' => 'medium',
                        'text_color' => '#ffffff',
                        'button_text' => 'Get Started',
                        'button_url' => '/contact',
                        'button_style' => 'primary',
                        'button_target' => '_self',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'spacer',
                    'content' => ['height' => '60px'],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'heading',
                    'content' => [
                        'text' => 'Our Services',
                        'level' => 'h2',
                        'alignment' => 'center',
                        'fontColor' => '#000000',
                        'backgroundType' => 'none',
                        'backgroundColor' => '',
                        'backgroundImage' => '',
                        'height' => 'auto',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'richtext',
                    'content' => [
                        'html' => '<p>This is a full-width template that allows you to showcase your content without any sidebars. Perfect for landing pages, portfolios, and content-focused websites.</p>',
                        'style' => 'normal',
                        'backgroundType' => 'none',
                        'backgroundColor' => '',
                        'backgroundImage' => '',
                        'height' => 'auto',
                        'padding' => '',
                    ],
                    'width' => 'full',
                ],
            ],
            'sidebar-right' => [
                [
                    'block_type' => 'hero_section',
                    'content' => [
                        'heading' => 'Main Content Area',
                        'subheading' => 'With a right sidebar for additional information',
                        'background_type' => 'color',
                        'background_color' => '#3b82f6',
                        'background_image_url' => '',
                        'background_video_url' => '',
                        'overlay_color' => '#000000',
                        'overlay_opacity' => 0.2,
                        'alignment' => 'center',
                        'height' => 'medium',
                        'text_color' => '#ffffff',
                        'button_text' => 'Learn More',
                        'button_url' => '/about',
                        'button_style' => 'primary',
                        'button_target' => '_self',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'spacer',
                    'content' => ['height' => '40px'],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'two_column',
                    'content' => [
                        'columns' => [
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Main Content',
                                            'level' => 'h2',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>The main content area is wider, perfect for detailed articles and information. The sidebar on the right can contain widgets, links, or additional content.</p>',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Sidebar',
                                            'level' => 'h3',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>Additional content, navigation, or widgets can be placed here.</p>',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'width' => 'full',
                ],
            ],
            'sidebar-left' => [
                [
                    'block_type' => 'hero_section',
                    'content' => [
                        'heading' => 'Main Content Area',
                        'subheading' => 'With a left sidebar for navigation or widgets',
                        'background_type' => 'color',
                        'background_color' => '#10b981',
                        'background_image_url' => '',
                        'background_video_url' => '',
                        'overlay_color' => '#000000',
                        'overlay_opacity' => 0.2,
                        'alignment' => 'center',
                        'height' => 'medium',
                        'text_color' => '#ffffff',
                        'button_text' => 'Explore',
                        'button_url' => '/products',
                        'button_style' => 'primary',
                        'button_target' => '_self',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'spacer',
                    'content' => ['height' => '40px'],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'two_column',
                    'content' => [
                        'columns' => [
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Sidebar',
                                            'level' => 'h3',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>Navigation or widget content can be placed here on the left side.</p>',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Main Content',
                                            'level' => 'h2',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>The main content area is wider, perfect for detailed articles and information. The sidebar on the left is ideal for navigation menus.</p>',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'width' => 'full',
                ],
            ],
            'two-column' => [
                [
                    'block_type' => 'hero_section',
                    'content' => [
                        'heading' => 'Two Column Layout',
                        'subheading' => 'Perfect for balanced content presentation',
                        'background_type' => 'color',
                        'background_color' => '#8b5cf6',
                        'background_image_url' => '',
                        'background_video_url' => '',
                        'overlay_color' => '#000000',
                        'overlay_opacity' => 0.2,
                        'alignment' => 'center',
                        'height' => 'medium',
                        'text_color' => '#ffffff',
                        'button_text' => 'Discover',
                        'button_url' => '/features',
                        'button_style' => 'primary',
                        'button_target' => '_self',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'spacer',
                    'content' => ['height' => '60px'],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'heading',
                    'content' => [
                        'text' => 'Featured Content',
                        'level' => 'h2',
                        'alignment' => 'center',
                        'fontColor' => '#000000',
                        'backgroundType' => 'none',
                        'backgroundColor' => '',
                        'backgroundImage' => '',
                        'height' => 'auto',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'two_column',
                    'content' => [
                        'columns' => [
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Left Column',
                                            'level' => 'h3',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>This two-column layout provides a balanced way to present content side by side. Perfect for comparisons, feature lists, or related content.</p>',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Right Column',
                                            'level' => 'h3',
                                            'alignment' => 'left',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>The equal width columns create visual balance and make it easy for users to scan and compare information.</p>',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'width' => 'full',
                ],
            ],
            'three-column' => [
                [
                    'block_type' => 'hero_section',
                    'content' => [
                        'heading' => 'Three Column Layout',
                        'subheading' => 'Ideal for showcasing multiple features or services',
                        'background_type' => 'color',
                        'background_color' => '#f59e0b',
                        'background_image_url' => '',
                        'background_video_url' => '',
                        'overlay_color' => '#000000',
                        'overlay_opacity' => 0.2,
                        'alignment' => 'center',
                        'height' => 'medium',
                        'text_color' => '#ffffff',
                        'button_text' => 'View All',
                        'button_url' => '/services',
                        'button_style' => 'primary',
                        'button_target' => '_self',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'spacer',
                    'content' => ['height' => '60px'],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'heading',
                    'content' => [
                        'text' => 'Our Features',
                        'level' => 'h2',
                        'alignment' => 'center',
                        'fontColor' => '#000000',
                        'backgroundType' => 'none',
                        'backgroundColor' => '',
                        'backgroundImage' => '',
                        'height' => 'auto',
                    ],
                    'width' => 'full',
                ],
                [
                    'block_type' => 'three_column',
                    'content' => [
                        'columns' => [
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Feature One',
                                            'level' => 'h3',
                                            'alignment' => 'center',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>This three-column layout is perfect for displaying multiple features, services, or products in an organized manner.</p>',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Feature Two',
                                            'level' => 'h3',
                                            'alignment' => 'center',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>Each column can contain different types of content including images, text, buttons, and more.</p>',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => [
                                            'text' => 'Feature Three',
                                            'level' => 'h3',
                                            'alignment' => 'center',
                                        ],
                                    ],
                                    [
                                        'type' => 'richtext',
                                        'content' => [
                                            'html' => '<p>The balanced layout makes it easy for users to compare and navigate through your content.</p>',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'width' => 'full',
                ],
            ],
        ];

        return $blocks[$templateSlug] ?? [];
    }
}
