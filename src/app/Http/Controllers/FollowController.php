<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\FollowReceived;

class FollowController extends Controller
{
    public function follow(User $user)
    {
        if (auth()->id() !== $user->id) {
            auth()->user()->following()->syncWithoutDetaching([$user->id]);
            $user->notify(new FollowReceived(auth()->user()));
        }

        return back();
    }

    public function unfollow(User $user)
    {
        auth()->user()->following()->detach($user->id);

        return back();
    }
}
