<div
    x-data="{
        liked: {{ $hasLiked ? 'true' : 'false' }},
        likeCount: {{ $post->likes->count() }},
        toggleLike() {
            fetch('{{ route('posts.like', $post) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                this.liked = data.liked;
                this.likeCount = data.likeCount;
            });
        }
    }"
    class="text-sm text-gray-400">
    <div class="flex items-center gap-4 mt-2">
        <span
            x-text="likeCount + ' curtidas'"
            @mouseup.stop="openPeople({ type: 'likes', postId: {{ $post->id }} });"
            class="cursor-pointer hover:underline"></span>
        <span>{{ $post->comments->count() }} comentários</span>
        <span>{{ $post->reposts->count() }} compartilhamentos</span>
    </div>

    <hr class="mt-3 border-gray-700">

    <div class="flex">
        <button
            @mouseup.stop="toggleLike"
            class="flex flex-1 items-center justify-center gap-2 py-3 hover:text-white transition">
            <i :class="liked ? 'fas fa-thumbs-up text-blue-500' : 'fas fa-thumbs-up'"></i>
            <span x-text="liked ? 'Curtiu' : 'Curtir'"></span>
        </button>

        <button
            class="flex flex-1 items-center justify-center gap-2 py-3 hover:text-white transition"
            @mouseup.stop="openPost({{ $post->id }});">
            <i class="fas fa-comment"></i>
            Comentar
        </button>

        <button
            type="submit"
            class="flex flex-1 items-center justify-center gap-2 py-3 hover:text-white transition"
            @mouseup.stop="openFormRepostModal = true; $dispatch('repost', { ...{{ $post->toJson() }}, type: 'post' });">
            <i class="fas fa-share"></i>
            Compartilhar
        </button>
    </div>
</div>