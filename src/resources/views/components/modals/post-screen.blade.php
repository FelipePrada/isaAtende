<x-modal name="openPostModal" id="openPostModal" :width="'full'" :maxWidth="'3xl'">
    <div x-data="postData({{ auth()->id() }})" x-init="init()" @click.outside="closeModal()" class="text-white p-6 overflow-y-auto max-h-[80vh] scroll-touch w-full lg:min-w-3xl lg:max-w-3xl custom-scroll">

        <template x-if="post.id">
            <div class="w-full">
                <h2 class="text-xl text-center font-bold mb-2"
                    x-text="'Post de ' + post.user.name.split(' ')[0]">
                </h2>

                <div class="flex items-center gap-3 mb-2">
                    <a :href="`/${post.user.slug}`">
                        <img :src="post.user.image_url"
                            :alt="post.user.name"
                            class="w-10 h-10 rounded-full object-cover border border-gray-700">
                    </a>
                    <div>
                        <a :href="`/${post.user.slug}`">
                            <p class="text-md font-semibold" x-text="post.user.name"></p>
                        </a>
                        <p class="text-sm text-gray-400" x-text="post.created_at_diff"></p>
                    </div>
                </div>

                <template x-if="!post.repost">
                    <p class="my-4 text-white" x-html="post.content.replace(/\n/g, '<br>')"></p>
                </template>

                <template x-if="post.repost">
                    <div>
                        <p class="text-sm text-gray-400 mb-2">
                            Compartilhou uma publicação de <b x-text="post.repost.user.name"></b>
                        </p>

                        <p class="mb-2 text-white"
                            x-html="post.content ? post.content.replace(/\n/g, '<br>') : ''">
                        </p>

                        <hr class="mb-3 border-gray-700">
                        <div class="text-sm">
                            <div class="flex items-center gap-3 mb-2">
                                <a :href="`/${post.repost.user.slug}`">
                                    <img :src="post.repost.user.image_url"
                                        :alt="post.repost.user.name"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-700">
                                </a>
                                <div>
                                    <a :href="`/${post.repost.user.slug}`">
                                        <p class="font-semibold text-white text-sm" x-text="post.repost.user.name"></p>
                                    </a>
                                    <p class="text-xs text-gray-400" x-text="post.repost.created_at_diff"></p>
                                </div>
                            </div>

                            <p class="mb-2 text-white"
                                x-html="post.repost.content ? post.repost.content.replace(/\n/g, '<br>') : ''">
                            </p>

                        </div>
                    </div>
                </template>

                <template x-if="(post.repost?.medias?.length ?? 0) > 0 || (post.medias?.length ?? 0) > 0">
                    <div class="swiper mySwiper w-full md:w-[60%] aspect-square overflow-hidden rounded my-4 mx-auto relative">
                        <div class="swiper-wrapper">
                            <template
                                x-for="media in (post.repost?.medias?.length > 0 ? post.repost.medias : post.medias)"
                                :key="media.id">
                                <div class="swiper-slide">
                                    <template x-if="media.media_type === 'image'">
                                        <img
                                            :src="`/storage/${media.media_path}`"
                                            @click="$store.imageModal.open($event, `/storage/${media.media_path}`)"
                                            class="my-2 rounded-lg w-full h-full object-cover cursor-zoom-in" />
                                    </template>
                                    <template x-if="media.media_type === 'video'">
                                        <video controls class="rounded-lg w-full h-full object-cover">
                                            <source :src="`/storage/${media.media_path}`" type="video/mp4" />
                                        </video>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <!-- Navegação -->
                        <button type="button" class="prev-btn absolute left-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md z-50">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="next-btn absolute right-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 rounded-full shadow-md z-50">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        <div class="swiper-pagination"></div>
                    </div>
                </template>

                <template x-if="post.reposted_event_html">
                    <div class="w-full sm:w-[50%] mx-auto my-4" x-html="post.reposted_event_html"></div>
                </template>

                <div x-data="postActions()" x-effect="setPost(post)" class="text-sm text-gray-400">
                    <hr class="my-3 border-gray-800">
                    <div class="flex justify-left gap-4">
                        <button
                            @mouseup.stop="toggleLike"
                            class="flex items-center gap-2 hover:text-white transition">
                            <i :class="liked ? 'fas fa-thumbs-up text-blue-500' : 'fas fa-thumbs-up'"></i>
                            <span x-text="likeCount"></span>
                        </button>
                        <button
                            type="submit"
                            class="flex items-center gap-2 hover:text-white transition"
                            @mouseup.stop="repost">
                            <i class="fas fa-share"></i>
                            <span x-text="shareCount"></span>
                        </button>
                    </div>
                </div>


                <h3 class="text-lg font-semibold mt-4 mb-2">Comentários</h3>

                <div class="my-4">
                    <textarea x-model="newComment" class="w-full bg-transparent text-white p-2 rounded border-white/20" rows="2" placeholder="Escreva um comentário..."></textarea>
                    <x-primary-button class="mt-2" @click="submitComment">
                        <span>Comentar</span>
                    </x-primary-button>
                </div>

                <div class="space-y-3 mb-4">
                    <template x-for="comment in comments" :key="comment.id">
                        <div class="bg-black/20 p-2 rounded-lg relative">
                            <div class="flex items-center gap-3 mb-2">
                                <img :src="comment.user.image_url"
                                    :alt="comment.user.name"
                                    class="w-10 h-10 rounded-full object-cover border border-gray-700">
                                <div>
                                    <p class="text-sm font-semibold" x-text="comment.user.name"></p>
                                    <p class="text-xs text-gray-400" x-text="comment.created_at_diff"></p>
                                </div>
                            </div>

                            <div class="flex justify-between items-center">
                                <p class="mb-2" x-html="comment.content.replace(/\n/g, '<br>')"></p>

                                <button
                                    @click="toggleCommentLike(comment)"
                                    class="flex items-center gap-1 text-sm hover:text-blue-500 transition cursor-pointer select-none">
                                    <i :class="comment.liked ? 'fas fa-thumbs-up text-blue-500' : 'fas fa-thumbs-up'"></i>
                                    <span x-text="comment.likeCount || 0"></span>
                                </button>
                            </div>

                            <template x-if="comment.user_id === loggedInUserId">
                                <button
                                    @click="deleteComment(comment.id)"
                                    class="absolute top-2 right-2 text-red-400 hover:text-red-600 text-xs">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </template>
                        </div>
                    </template>

                </div>
            </div>
        </template>

    </div>
</x-modal>


<script>
    function postData(loggedInUserId) {
        return {
            post: {},
            comments: [],
            newComment: '',
            loggedInUserId: loggedInUserId,
            openPost(id) {
                fetch(`/posts/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        this.post = data.post;

                        this.comments = data.comments.map(c => ({
                            ...c,
                            liked: c.likes.some(like => like.user_id === this.loggedInUserId),
                            likeCount: c.likes.length
                        }));
                        this.newComment = '';

                        this.$nextTick(() => {
                            let medias = this.post.repost?.medias || this.post.medias || [];
                            if (Array.isArray(medias) && medias.length > 0) {
                                const swiperEl = this.$el.querySelector('.mySwiper');
                                if (swiperEl) {
                                    if (swiperEl.swiper) {
                                        swiperEl.swiper.destroy(true, true);
                                    }
                                    new Swiper(swiperEl, {
                                        loop: swiperEl.querySelectorAll('.swiper-slide').length > 1,
                                        pagination: {
                                            el: swiperEl.querySelector('.swiper-pagination'),
                                            clickable: true,
                                        },
                                        navigation: {
                                            nextEl: swiperEl.querySelector('.next-btn'),
                                            prevEl: swiperEl.querySelector('.prev-btn'),
                                        },
                                    });
                                }
                            }
                        });

                        this.openPostModal = true;
                        window.dispatchEvent(new CustomEvent('openPostModal'));
                    });
            },
            closeModal() {
                this.openPostModal = false;
                this.post = {};
                this.comments = [];
                this.newComment = '';
            },
            submitComment() {
                fetch(`/posts/${this.post.id}/comment`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            content: this.newComment
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.comments.push(data.comment);
                        this.newComment = '';
                    });
            },
            deleteComment(commentId) {
                if (!confirm('Tem certeza que deseja excluir este comentário?')) return;

                fetch(`/comments/${commentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        }
                    })
                    .then(res => {
                        if (res.ok) {
                            this.comments = this.comments.filter(c => c.id !== commentId);
                        }
                    });
            },
            toggleCommentLike(comment) {
                fetch(`/comments/${comment.id}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        comment.liked = data.liked;
                        comment.likeCount = data.likeCount;
                    });
            },
            init() {
                window.openPost = (id) => this.openPost(id);
            }
        }
    }

    function postActions() {
        return {
            id: null,
            liked: false,
            likeCount: 0,
            shareCount: 0,
            user: {},

            setPost(post) {
                if (!post || !post.id) return;
                this.id = post.id;
                this.liked = post.hasLiked || false;
                this.likeCount = post.likes.length || 0;
                this.shareCount = post.reposts.length || 0;
                this.user = post.user;
            },

            toggleLike() {
                fetch(`/posts/${this.id}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({})
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.liked = data.liked;
                        this.likeCount = data.likeCount;
                    });
            },

            repost() {
                this.$dispatch('repost', { id: this.id, type: 'post' });
                this.openFormRepostModal = true;
            }
        };
    }
</script>