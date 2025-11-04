<?php

namespace App\Services\Post;

use App\Models\Post;

class Service
{
    public function store($data)
    {
        $tags = $data['tags'] ?? [];
        unset($data['tags']);
        $post = Post::create($data);

        // Привязываем теги
        if (!empty($tags)) {
            $post->tags()->attach($tags);
        }
    }
    public function update($post, $data)
    {
        $tags = $data['tags'];
        unset($data['tags']);
        $post->update($data);
        $post->tags()->sync($tags);
    }
}
