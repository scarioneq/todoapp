<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\User;

class TagService
{
    public function create(User $user, array $data): Tag
    {
        return $user->tags()->create([
            'name' => $data['name'],
            'color' => $data['color'] ?? null,
        ]);
    }

    public function update(Tag $tag, array $data): Tag
    {
        $tag->update([
            'name' => $data['name'] ?? $tag->name,
            'color' => $data['color'] ?? $tag->color,
        ]);

        return $tag;
    }

    public function delete(Tag $tag): void
    {
        $tag->delete();
    }
}
