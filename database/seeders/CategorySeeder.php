<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Updates',
                'slug' => 'updates',
                'icon' => '<svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M11.3 1.046A1 1 0 0112 2v6h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 19v-6H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/></svg>',
                'bgcolor' => '#FEE2E2',
                'textColor' => '#EF4444',
                'sort_order' => 1,
            ],

            [
                'name' => 'Traffic',
                'slug' => 'traffic',
                'icon' => '<svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path d="M3 11l1.5-4.5A2 2 0 016.4 5h7.2a2 2 0 011.9 1.5L17 11v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H6v1a1 1 0 01-1 1H4a1 1 0 01-1-1v-5z"/><circle cx="6.5" cy="14.5" r="1"/><circle cx="13.5" cy="14.5" r="1"/></svg>',
                'bgcolor' => '#F97316',
                'textColor' => '#FFFFFF',
                'sort_order' => 2,
            ],

            [
                'name' => 'Security',
                'slug' => 'security',
                'icon' => '<svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1L3 4v6c0 4.418 3.134 8.263 7 9 3.866-.737 7-4.582 7-9V4l-7-3z" clip-rule="evenodd"/></svg>',
                'bgcolor' => '#3B82F6',
                'textColor' => '#FFFFFF',
                'sort_order' => 3,
            ],

            [
                'name' => 'Buy & Sell',
                'slug' => 'buy-sell',
                'icon' => '<svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h1a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h1zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5z" clip-rule="evenodd"/></svg>',
                'bgcolor' => '#22C55E',
                'textColor' => '#FFFFFF',
                'sort_order' => 4,
            ],

            [
                'name' => 'Events',
                'slug' => 'events',
                'icon' => '<svg class="w-4 h-4 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm10 6H4v7h12V8z" clip-rule="evenodd"/></svg>',
                'bgcolor' => '#8B5CF6',
                'textColor' => '#FFFFFF',
                'sort_order' => 5,
            ],

            [
                'name' => 'Services',
                'slug' => 'services',
                'icon' => '<svg class="w-4 h-4 text-brand-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/></svg>',
                'bgcolor' => '#F59E0B',
                'textColor' => '#FFFFFF',
                'sort_order' => 6,
            ],

        ];

        foreach ($categories as $category) {

            Category::updateOrCreate(

                ['slug' => $category['slug']],

                $category

            );

        }
    }
}
