<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RepostCreated extends Notification
{
    use Queueable;

    protected $reposter;
    protected $repostId;

    public function __construct($reposter, $repostId)
    {
        $this->reposter = $reposter;
        $this->repostId = $repostId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'sender_name' => $this->reposter->name,
            'message' => "compartilhou sua publicação.",
            'user_id' => $this->reposter->id,
            'post_id' => $this->repostId,
            'user_image' => $this->reposter->image_path ? asset('storage/' . $this->reposter->image_path) : asset('img/default-user.png'),
        ];
    }
}