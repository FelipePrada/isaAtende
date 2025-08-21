<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FollowReceived extends Notification
{
    use Queueable;

    protected $follower;
    protected $postId;

    public function __construct($follower)
    {
        $this->follower = $follower;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'sender_name' => $this->follower->name,
            'message' => "começou a seguir você.",
            'user_id' => $this->follower->id,
            'slug' => $this->follower->slug,
            'user_image' => $this->follower->image_path ? asset('storage/' . $this->follower->image_path) : asset('img/default-user.png'),
        ];
    }
}