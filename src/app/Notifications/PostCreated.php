<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostCreated extends Notification
{
    use Queueable;

    protected $post;

    public function __construct(Post $post) {
        $this->post = $post;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'sender_name' => $this->post->user->name,
            'message' => "fez uma nova publicação.",
            'post_id' => $this->post->id,
            'user_id' => $this->post->user_id,
            'user_image' => $this->post->user->image_path ? asset('storage/' . $this->post->user->image_path) : asset('img/default-user.png'),
        ];
    }
}