<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentReceived extends Notification
{
    use Queueable;

    protected $commenter;
    protected $postId;

    public function __construct($commenter, $postId)
    {
        $this->commenter = $commenter;
        $this->postId = $postId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'sender_name' => $this->commenter->name,
            'message' => "comentou em sua publicação.",
            'user_id' => $this->commenter->id,
            'post_id' => $this->postId,
            'user_image' => $this->commenter->image_path ? asset('storage/' . $this->commenter->image_path) : asset('img/default-user.png'),
        ];
    }
}