<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Notifications\CommentLikeReceived;

class CommentController extends Controller {
    public function destroy(Comment $comment) {
        if ($comment->user_id !== auth()->guard()->id()) {
            abort(403);
        }

        $comment->delete();

        return response()->json(['success' => true]);
    }

    public function toggleLike(Request $request, $commentId) {
        $user = auth()->user();
        $comment = Comment::with('post', 'user')->findOrFail($commentId);

        $like = $comment->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $comment->likes()->create(['user_id' => $user->id]);
            $liked = true;

            if ($comment->user_id !== $user->id) {
                $comment->user->notify(new CommentLikeReceived(
                    $user,
                    $comment->post_id,
                    $comment->id
                ));
            }
        }

        $likeCount = $comment->likes()->count();

        return response()->json([
            'liked' => $liked,
            'likeCount' => $likeCount,
        ]);
    }
}
