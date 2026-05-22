<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        Post::create([
            'title' => 'Selamat Datang di Platform Donasi Kami',
            'excerpt' => 'Platform donasi yang memudahkan Anda untuk berbagi kebaikan',
            'content' => '<p>Selamat datang di platform donasi kami. Kami hadir untuk memudahkan Anda dalam berbagi kebaikan kepada sesama.</p>',
            'status' => 'published',
            'published_at' => now(),
            'user_id' => $user->id,
        ]);
    }
}