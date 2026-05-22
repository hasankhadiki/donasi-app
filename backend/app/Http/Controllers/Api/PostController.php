<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Post::with('categories')->where('status', 'published');

        if ($request->search) {
            $query->where('title', 'ilike', "%{$request->search}%");
        }

        if ($request->category) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $query->latest();

        if ($request->page) {
            $query->skip($request->page * 12);
        }

        $posts = $query->paginate(12);

        return $this->success(
            PostResource::collection($posts),
            'Daftar berita',
            [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'total' => $posts->total()
            ]
        );
    }

    public function show($slug)
    {
        $post = Post::with('categories')->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if(!$post){
            return $this->error(
                'Berita tidak ditemukan',
                404
            );
        }

        return $this->success(
            new PostResource($post),
            'Detail berita'
        );
    }
}
