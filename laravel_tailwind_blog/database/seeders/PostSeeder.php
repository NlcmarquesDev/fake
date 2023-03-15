<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $chunkSize = 1000;
        $postsCount = 5000;

        $posts = Post::factory()->count($postsCount)->make();
        $chunck = array_chunk($posts->toArray(), $chunkSize);

        foreach ($chunck as $chunk) {
            Post::insert($chunk);
        }
    }
}
