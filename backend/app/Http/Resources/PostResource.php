<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'thumbnail' =>  $this->featured_image ? asset('storage/' . $this->featured_image): null,
            'categories' => $this->categories->pluck('name')->implode(', '),
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'author' => $this->author ? $this->author->name : null,
        ];
    }
}
