<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Post;

class PostActions extends Component
{
    public Post $post;
    public bool $hasLiked;

    public function __construct(Post $post, bool $hasLiked)
    {
        $this->post = $post;
        $this->hasLiked = $hasLiked;
    }

    public function render(): View|Closure|string
    {
        return view('components.post-actions');
    }
}
