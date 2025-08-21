<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller {
    public function search(Request $request) {
        $query = $request->query('q');

        if (!$query || strlen($query) < 3) {
            return response()->json([]);
        }

        $users = User::where('name', 'ILIKE', '%' . $query . '%')
            ->orWhere('slug', 'ILIKE', '%' . $query . '%')
            ->orWhere('name', 'ILIKE', '%' . $query . '%')
            ->orWhereHas('keywords', function ($q) use ($query) {
                $q->where('name', 'ILIKE', '%' . $query . '%');
            })
            ->limit(10)
            ->get()
            ->map(function ($user) use ($query) {
                $matchedKeyword = $user->keywords->first(function ($kw) use ($query) {
                    return stripos($kw->name, $query) !== false;
                });

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'slug' => $user->slug,
                    'image' => $user->image_path
                        ? asset('storage/' . $user->image_path)
                        : asset('img/default-user.png'),
                    'keywords' => $user->keywords->pluck('name')->toArray(),
                    'matched_keyword' => $matchedKeyword ? $matchedKeyword->name : null,
                ];
            });

        return response()->json($users);
    }

    public function followers(User $user) {
        $followers = $user->followers()->with('profile')->get()->map(function ($follower) {
            return [
                'id' => $follower->id,
                'name' => $follower->name,
                'slug' => $follower->slug,
                'image_url' => $follower->image_url,
                'is_following' => auth()->check() ? auth()->user()->isFollowing($follower) : false,
            ];
        });

        return response()->json($followers);
    }

    public function following(User $user) {
        $following = $user->following()->with('profile')->get()->map(function ($followed) {
            return [
                'id' => $followed->id,
                'name' => $followed->name,
                'slug' => $followed->slug,
                'image_url' => $followed->image_url,
                'is_following' => auth()->check() ? auth()->user()->isFollowing($followed) : false,
            ];
        });

        return response()->json($following);
    }
}
