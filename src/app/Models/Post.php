<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
        'repost_id',
        'event_id',
    ];

    protected $appends = ['created_at_diff'];

    public function getCreatedAtDiffAttribute() {
        return $this->created_at->diffForHumans();
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function likes() {
        return $this->hasMany(Like::class);
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function repost() {
        return $this->belongsTo(Post::class, 'repost_id');
    }

    public function reposts() {
        return $this->hasMany(Post::class, 'repost_id');
    }

    public function reposted_event() {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function views() {
        return $this->hasMany(PostView::class);
    }

    public function medias() {
        return $this->hasMany(PostMedia::class);
    }
}
