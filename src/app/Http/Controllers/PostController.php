<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Notifications\PostCreated;
use App\Notifications\LikeReceived;
use App\Notifications\RepostCreated;
use App\Notifications\CommentReceived;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Helpers\TextHelper;

class PostController extends Controller {
    public function store(Request $request) {
        $user = auth()->guard()->user();

        $request->validate([
            'content' => 'nullable|string',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:102400',
            'cropped_images' => 'nullable|array'
        ]);

        $post = Post::create([
            'user_id' => $user->id,
            'content' => $request->input('content')
        ]);

        $croppedImages = $request->input('cropped_images', []);

        foreach ($croppedImages as $cropped) {
            if (preg_match('/^data:image\/(\w+);base64,/', $cropped, $matches)) {
                $extension = strtolower($matches[1]);
                $cropped = substr($cropped, strpos($cropped, ',') + 1);
                $cropped = base64_decode($cropped);

                $filename = 'posts/' . uniqid() . '.' . $extension;
                Storage::disk('public')->put($filename, $cropped);

                $post->medias()->create([
                    'media_path' => $filename,
                    'media_type' => 'image',
                ]);
            }
        }

        if ($request->hasFile('media')) {
            $files = $request->file('media');

            foreach ($files as $file) {
                $mimeType = $file->getMimeType();

                if (str_starts_with($mimeType, 'image/')) {
                    if (empty($croppedImages)) {
                        $mediaPath = $file->store('posts', 'public');

                        $post->medias()->create([
                            'media_path' => $mediaPath,
                            'media_type' => 'image',
                        ]);
                    }
                } elseif (str_starts_with($mimeType, 'video/')) {
                    $existingVideo = $post->medias()->where('media_type', 'video')->exists();
                    if (!$existingVideo) {
                        $mediaPath = $file->store('posts', 'public');

                        $post->medias()->create([
                            'media_path' => $mediaPath,
                            'media_type' => 'video',
                        ]);
                    }
                }
            }
        }

        $followers = $user->followers;

        foreach ($followers as $follower) {
            $follower->notify(new PostCreated($post));
        }

        return redirect()->back()->with('success', 'Post criado com sucesso!');
    }

    public function update(Request $request, Post $post) {
        $user = auth()->user();

        if ($user->id !== $post->user_id) {
            abort(403, 'Ação não autorizada.');
        }

        $request->validate([
            'content' => 'nullable|string',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:102400',
            'cropped_images' => 'nullable|array',
        ]);

        $post->content = $request->input('content');
        $post->save();

        $hasNewImages = $request->hasFile('media') || !empty($request->input('cropped_images', []));

        if ($hasNewImages) {
            // Remove mídias antigas
            foreach ($post->medias as $media) {
                if ($media->media_path && Storage::disk('public')->exists($media->media_path)) {
                    Storage::disk('public')->delete($media->media_path);
                }
                $media->delete();
            }

            $croppedImages = $request->input('cropped_images', []);

            if (!empty($croppedImages)) {
                // Salva só as imagens base64 (cropped)
                foreach ($croppedImages as $cropped) {
                    if (preg_match('/^data:image\/(\w+);base64,/', $cropped, $matches)) {
                        $extension = strtolower($matches[1]);
                        $croppedData = substr($cropped, strpos($cropped, ',') + 1);
                        $croppedData = base64_decode($croppedData);

                        $filename = 'posts/' . uniqid() . '.' . $extension;
                        Storage::disk('public')->put($filename, $croppedData);

                        $post->medias()->create([
                            'media_path' => $filename,
                            'media_type' => 'image',
                        ]);
                    }
                }
            } elseif ($request->hasFile('media')) {
                // Salva arquivos enviados via upload
                $files = $request->file('media');

                foreach ($files as $file) {
                    $mimeType = $file->getMimeType();

                    if (str_starts_with($mimeType, 'image/')) {
                        $mediaPath = $file->store('posts', 'public');

                        $post->medias()->create([
                            'media_path' => $mediaPath,
                            'media_type' => 'image',
                        ]);
                    } elseif (str_starts_with($mimeType, 'video/')) {
                        $existingVideo = $post->medias()->where('media_type', 'video')->exists();
                        if (!$existingVideo) {
                            $mediaPath = $file->store('posts', 'public');

                            $post->medias()->create([
                                'media_path' => $mediaPath,
                                'media_type' => 'video',
                            ]);
                        }
                    }
                }
            }
        }
        return redirect()->back()->with('success', 'Post atualizado com sucesso!');
    }

    public function show(Post $post) {
        $user = auth()->guard()->user();

        $post->load(
            'user',
            'medias',
            'repost.medias',
            'comments.user',
            'comments.likes',
            'repost.user',
            'reposted_event',
            'likes',
            'reposts'
        );

        if ($post->reposted_event) {
            $event = $post->reposted_event;

            $event->is_registered = $user
                ? $event->users()->where('user_id', $user->id)->exists()
                : false;

            $post->reposted_event_html = view('components.event-card', [
                'event' => $event,
                'showAdminButtons' => false,
            ])->render();
        } else {
            $post->reposted_event_html = null;
        }

        $post->hasLiked = $post->likes->contains('user_id', $user->id);

        $post->content = nl2br(TextHelper::linkify($post->content));

        return response()->json([
            'post' => $post,
            'comments' => $post->comments()->with('user', 'likes')->latest()->get(),
        ]);
    }


    public function destroy(Post $post) {
        $user = auth()->guard()->user();

        if ($user->id !== $post->user_id) {
            abort(403, 'Ação não autorizada.');
        }

        foreach ($post->medias as $media) {
            if ($media->media_path) {
                Storage::delete($media->media_path);
            }
            $media->delete();
        }

        $post->delete();

        return redirect()->back()->with('success', 'Post excluído com sucesso.');
    }

    public function repost(Request $request, Post $post) {
        $request->validate([
            'content' => 'nullable|string',
        ]);

        $user = auth()->guard()->user();

        DB::transaction(function () use ($request, $user, $post) {
            $newPost = Post::create([
                'user_id'   => $user->id,
                'content'   => $request->content,
                'repost_id' => $post->id,
                'event_id'  => $post->event_id,
            ]);

            if ($post->user_id !== $user->id) {
                $post->user->notify(new RepostCreated($user, $newPost->id));
            }
        });

        return back()->with('success', 'Post compartilhado com sucesso.');
    }

    public function like(Post $post) {
        $user = auth()->guard()->user();

        $liked = $post->likes()->where('user_id', $user->id)->exists();

        if ($liked) {
            $post->likes()->where('user_id', $user->id)->delete();
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            if ($post->user_id !== $user->id) {
                $post->user->notify(new LikeReceived($user, $post->id));
            }
        }
        return response()->json([
            'liked' => !$liked,
            'likeCount' => $post->likes()->count(),
        ]);
    }


    public function comment(Request $request, Post $post) {
        $user = auth()->guard()->user();

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth()->guard()->user()->id,
            'content' => $validated['content'],
        ]);

        $comment->load('user');

        if ($post->user_id !== $user->id) {
            $post->user->notify(new CommentReceived($user, $post->id));
        }

        return response()->json([
            'comment' => $comment,
        ]);
    }

    public function markAsViewed(Post $post) {
        $user = auth()->guard()->user();

        $alreadyViewed = $post->views()->where('user_id', $user->id)->exists();

        if (!$alreadyViewed) {
            $post->views()->create([
                'user_id' => $user->id,
            ]);
        }

        return response()->json(['viewed' => true]);
    }

    public function showLikes(Post $post) {
        $likes = $post->likes()->with('user')->get()->map(function ($like) {
            return [
                'id' => $like->user->id,
                'name' => $like->user->name,
                'slug' => $like->user->slug,
                'image_url' => $like->user->image_url,
                'is_following' => auth()->user()->following->contains($like->user->id),
            ];
        });

        return response()->json($likes);
    }
}
