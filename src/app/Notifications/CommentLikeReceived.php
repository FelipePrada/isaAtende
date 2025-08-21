<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentLikeReceived extends Notification
{
    use Queueable;

    protected $liker;
    protected $postId;

    public function __construct($liker, $postId)
    {
        $this->liker = $liker;
        $this->postId = $postId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'sender_name' => $this->liker->name,
            'message' => "curtiu seu comentário.",
            'user_id' => $this->liker->id,
            'post_id' => $this->postId,
            'user_image' => $this->liker->image_path ? asset('storage/' . $this->liker->image_path) : asset('img/default-user.png'),
        ];
    }
}