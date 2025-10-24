<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;

class PostController extends Controller
{


    public function post(Request $request)
    {
        $slug = $request->query('slug');
        $topic_name = null;

        $query = Post::select([
            'post.id',
            'post.slug',
            'post.title',
            'post.detail',
            'post.thumbnail',
            'post.type',
            'post.created_at',
            'post.description',
            'topic.name as topic_name',
            'post.status',
        ])
            ->join('topic', 'post.topic_id', '=', 'topic.id')
            ->where('post.status', 1)
            ->where('post.type', 'post');

        if ($slug) {
            $topic = Topic::where('slug', $slug)->first();
            if ($topic) {
                $query->where('topic.id', $topic->id);
                $topic_name = $topic->name;
            }
        }

        $list = $query->orderByDesc('post.created_at')->paginate(2);

        return view('frontend.post', compact('list', 'topic_name'));
    }



    public function postdetail($slug)
    {

        $post_item = Post::select(
            'post.*',
            'topic.name as topic_name'
        )
            ->join('topic', 'post.topic_id', '=', 'topic.id')
            ->where([
                ['post.status', '=', 1],
                
                ['post.slug', '=', $slug]
            ])
            ->first();

        if (!$post_item) {
            abort(404);
        }


        $post_list = Post::where('status', 1)
            ->where('id', '!=', $post_item->id)
            ->where('topic_id', $post_item->topic_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.post-detail', compact('post_item', 'post_list'));
    }


   

    public function pagedetail($slug)
    {

        $page_item = Post::select(
            'post.*'
        )
            ->where([
                ['post.status', '=', 1],
                ['post.slug', '=', $slug]
            ])
            ->first();

        if (!$page_item) {
            abort(404);
        }


        $page_list = Post::where('status', 1)
            ->where('id', '!=', $page_item->id)
            ->where('type', $page_item->type)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.page-detail', compact('page_item', 'page_list'));
    }
}


