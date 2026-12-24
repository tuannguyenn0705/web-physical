<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the full catalog on a fresh database. This deletes existing posts and deals, so never run it on production.
     */
    public function run(): void
    {
        // === 1. Create / Update Primary Admin User and Remove Others ===
        $admin = User::where('email', 'verdictlab@gmail.com')->first() ?: User::first();
        if ($admin) {
            $admin->update([
                'name' => 'VerdictTC Admin',
                'email' => 'verdictlab@gmail.com',
                'password' => bcrypt('Tuan2006@'),
                'email_verified_at' => now(),
            ]);
        } else {
            $admin = User::create([
                'name' => 'Verdict Lab Admin',
                'email' => 'verdictlab@gmail.com',
                'password' => bcrypt('Tuan2006@'),
                'email_verified_at' => now(),
            ]);
        }

        // Reassign any existing posts & comments to the admin user before cleanup
        Post::where('user_id', '!=', $admin->id)->update(['user_id' => $admin->id]);
        Comment::where('user_id', '!=', $admin->id)->update(['user_id' => $admin->id]);

        // Remove all other users so only verdictlab@gmail.com exists
        User::where('id', '!=', $admin->id)->delete();

        // === 2. Create the product categories ===
        $this->call(CategorySeeder::class);

        // === 3. Remove old posts and categories that are not part of the product catalog ===
        Post::query()->delete();
        Category::whereNotIn('slug', array_keys(CategorySeeder::definitions()))->delete();

        // === 4. Seed the general retail deals ===
        $this->call(DealSeeder::class);

        // === 5. Seed every review, partner deal, and static page ===
        $this->call(EditorialRefreshSeeder::class);

        // === 6. Update site settings ===
        Setting::set('site_name', 'VerdictTC.com');
        Setting::set('posts_per_page', '15');
        Setting::set('contact_email', 'editorial@verdicttc.com');
    }
}
