<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $posts = [

            [
                'category' => 'community',
                'content' => 'Heavy traffic around Aroma Junction this evening. If you are coming from the express, consider using the Club Road route.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Be careful around Ifite tonight. Someone reported phone snatching close to the junction.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Selling a clean HP EliteBook 840 G8. Battery lasts over 8 hours. DM if interested.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'A supermarket around Temp Site is hiring attendants. Salary starts from ₦80,000.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Football competition starts tomorrow at UNIZIK Sports Complex by 9 AM.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'services',
                'content' => 'Professional plumber available within Awka. Home service available.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'updates',
                'content' => 'Power has been restored around Agu Awka after yesterday’s outage.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Road construction near Eke Awka market is causing delays.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Lost a black wallet around Regina Junction this afternoon.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

            [
                'category' => 'community',
                'content' => 'Free medical outreach this Saturday at Aroma by 10 AM.',
                'latitude' => 6.2103150,
                'longitude' => 7.0718420,
                'display_name' => 'Awka, Anambra'
            ],

        ];

        foreach ($posts as $post) {

            $category = $categories
                ->firstWhere('slug', $post['category']);

            if (!$category) {
                continue;
            }

            Post::create([

                'user_id' => $users->random()->id,

                'category_id' => 1,

                'content' => $post['content'],

                'latitude' => $post['latitude'],

                'longitude' => $post['longitude'],

                'display_name' => $post['display_name'],

                'visibility' => 'public',

                'comments_enabled' => true,

                'is_active' => true,

            ]);

        }
    }
}
