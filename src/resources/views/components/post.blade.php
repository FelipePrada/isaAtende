@php
$hasLiked = $post->likes->contains('user_id', auth()->id());
$isOwner = auth()->id() === $post->user_id;
@endphp
<div
    class="bg-neutral-800 p-4 pb-0 rounded-lg mb-4"
    x-data="{
        isDragging: false,
        mouseDownInside: false,
        onMouseDown() {
            this.isDragging = false;
            this.mouseDownInside = true;
        },
        onMouseMove() {
            this.isDragging = true;
        },
        onMouseUp(event) {
            if (!this.isDragging && this.mouseDownInside) {
                const selection = window.getSelection();
                if (
                    selection && selection.toString().length === 0 && event.button === 0 &&
                    !event.shiftKey && !event.ctrlKey && !event.altKey && !event.metaKey
                ) {
                    // Se o modal da imagem está aberto, não abrir modal do post
                    if ($store.imageModal.show) {
                        return;
                    }

                    // Ou, alternativamente, se o clique veio da imagem, não abrir
                    if (event.target.closest('img.cursor-zoom-in')) {
                        return;
                    }

                    openPost({{ $post->id }});
                }
            }
            this.mouseDownInside = false;
            this.isDragging = false;
        }
    }"
    x-init="observePost($el, {{ $post->id }})"
    id="post-{{ $post->id }}"
    @mousedown="onMouseDown()"
    @mousemove="onMouseMove()"
    @mouseup="onMouseUp($event)">
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('profile.show', $post->user->slug) }}" @mouseup.stop>
            <img src="{{ $post->user->image_path ? asset('storage/' . $post->user->image_path) : asset('img/default-user.png') }}"
                alt="{{ $post->user->name }}"
                class="w-10 h-10 rounded-full object-cover border border-gray-600 min-w-[40px] min-h-[40px]" />

        </a>

        <div class="flex flex-col w-full">
            <div class="flex items-center justify-between w-full">
                {{-- Esquerda: nome + seguir --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('profile.show', $post->user->slug) }}" @mouseup.stop>
                        <p class="text-white font-semibold">{{ $post->user->name }}</p>
                    </a>

                    @if(auth()->id() !== $post->user->id)
                    <div x-data="followComponent({{ $post->user->id }}, {{ auth()->user()->following->contains($post->user->id) ? 'true' : 'false' }})">
                        <template x-if="following">
                            <button
                                @mouseup.stop="unfollow"
                                class="text-xs border border-white text-white rounded-full px-2 py-0.5 hover:bg-white/10 transition">
                                - Seguindo
                            </button>
                        </template>
                        <template x-if="!following">
                            <button
                                @mouseup.stop="follow"
                                class="text-xs border border-white text-white rounded-full px-2 py-0.5 hover:bg-white/10 transition">
                                + Seguir
                            </button>
                        </template>
                    </div>
                    @endif
                </div>

                {{-- Direita: botão excluir --}}
                @if($isOwner)
                <div class="flex items-center gap-2 flex-shrink-0">
                    {{-- Botão Editar --}}
                    <button
                        class="text-xs text-terracota-400 hover:text-terracota-500"
                        @mouseup.stop
                        @click.stop="openFormPostModal = true; $dispatch('edit-post', {{ json_encode([
                            'id' => $post->id,
                            'content' => $post->content,
                        ]) }})">
                        <i class="fas fa-edit"></i>
                    </button>

                    {{-- Botão Excluir --}}
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este post?');">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="text-xs text-red-400 hover:text-red-600"
                            @mouseup.stop>
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
                @endif
            </div>
            <p class="text-gray-400 text-xs">{{ $post->created_at_diff }}</p>
        </div>
    </div>
    @if($post->repost)
    <p class="text-sm text-gray-400 mb-2">
        Compartilhou uma publicação de <b>{{ $post->repost->user->name }}</b>
    </p>

    <x-read-more :content="$post->content" class="mb-2" />

    <hr class="mb-3 border-neutral-700">

    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('profile.show', $post->repost->user->slug) }}" @mouseup.stop>
            <img src="{{ $post->repost->user->image_path ? asset('storage/' . $post->repost->user->image_path) : asset('img/default-user.png') }}"
                alt="{{ $post->repost->user->name }}"
                class="w-10 h-10 rounded-full object-cover border border-gray-600">
        </a>
        <div>
            <a href="{{ route('profile.show', $post->repost->user->slug) }}" @mouseup.stop>
                <p class="text-white font-semibold">{{ $post->repost->user->name }}</p>
            </a>
            <p class="text-gray-400 text-xs">{{ $post->repost->created_at_diff }}</p>
        </div>
    </div>

    <x-read-more :content="$post->repost->content" />
    @else
    <x-read-more :content="$post->content" />
    @endif

    @if($post->reposted_event)
    <div class="w-full sm:w-[50%] mx-auto my-4">
        <x-event-card :event="$post->reposted_event" :showAdminButtons="false" />
    </div>
    @endif

    @php
    $medias = ($post->repost && $post->repost->medias->isNotEmpty())
    ? $post->repost->medias
    : $post->medias;
    @endphp

    @if($medias->isNotEmpty())
    <div class="swiper mySwiper w-full md:w-[70%] aspect-square overflow-hidden rounded my-4" @mouseup.stop>
        <div class="swiper-wrapper">
            @foreach($medias as $media)
            <div class="swiper-slide">
                @if($media->media_type === 'image' && $media->media_path)
                <img
                    src="{{ asset('storage/' . $media->media_path) }}"
                    class="rounded-lg w-full h-full object-cover cursor-zoom-in"
                    @click.stop="$store.imageModal.open($event, '{{ asset('storage/' . $media->media_path) }}')" />
                @elseif($media->media_type === 'video' && $media->media_path)
                <video controls class="rounded-lg w-full h-full object-cover">
                    <source src="{{ asset('storage/' . $media->media_path) }}" type="video/mp4">
                </video>
                @endif
            </div>
            @endforeach
        </div>

        @if($medias->count() > 1)
        <button type="button" class="prev-btn absolute left-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md z-50">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="next-btn absolute right-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md z-50">
            <i class="fas fa-chevron-right"></i>
        </button>
        <div class="swiper-pagination"></div>
        @endif
    </div>
    @endif

    <x-post-actions :post="$post" :hasLiked="$hasLiked" />
    <x-image-full />
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.mySwiper').forEach(function(swiperEl) {
            const swiperInstance = new Swiper(swiperEl, {
                loop: swiperEl.querySelectorAll('.swiper-slide').length > 1,
                pagination: {
                    el: swiperEl.querySelector('.swiper-pagination'),
                    clickable: true,
                },
                navigation: {
                    nextEl: swiperEl.querySelector('.next-btn'),
                    prevEl: swiperEl.querySelector('.prev-btn'),
                },
                on: {
                    slideChange: function() {
                        this.pagination.render();
                        this.pagination.update();
                    }
                }
            });
        });
    });

    function observePost(el, postId) {
        if (!('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    fetch(`/posts/${postId}/view`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        observer.observe(el);
    }
</script>