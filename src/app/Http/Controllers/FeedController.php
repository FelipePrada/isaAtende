<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller {
    public function index(Request $request) {
        $user = Auth::user();
        $viewedPostIds = $user->viewedPosts()->pluck('posts.id');
        $perPage = 10;

        $unseenPosts = Post::whereNotIn('id', $viewedPostIds)
            ->with(['user', 'medias', 'likes', 'comments.user', 'repost.user', 'reposted_event'])
            ->latest()
            ->paginate($perPage, ['*'], 'unseen_page');

        $seenPosts = Post::whereIn('id', $viewedPostIds)
            ->with(['user', 'medias', 'likes', 'comments.user', 'repost.user', 'reposted_event'])
            ->latest()
            ->paginate($perPage, ['*'], 'seen_page');

        $unseenPosts->each(function ($post) use ($user) {
            if ($post->reposted_event) {
                $post->reposted_event->is_registered = $user
                    ? $post->reposted_event->users()->where('user_id', $user->id)->exists()
                    : false;
            }
        });

        $seenPosts->each(function ($post) use ($user) {
            if ($post->reposted_event) {
                $post->reposted_event->is_registered = $user
                    ? $post->reposted_event->users()->where('user_id', $user->id)->exists()
                    : false;
            }
        });

        if ($request->ajax()) {
            if ($request->has('seen_page')) {
                return view('partials.posts', ['unseenPosts' => $seenPosts])->render();
            } else {
                return view('partials.posts', ['unseenPosts' => $unseenPosts])->render();
            }
        }

        $showZapModal = $user->first_login && in_array($user->profile_id, [1, 2]);

        if ($user->first_login) {
            $user->first_login = false;
            $user->save();
        }

        return view('feed', compact('unseenPosts', 'seenPosts', 'showZapModal'));
    }
}
