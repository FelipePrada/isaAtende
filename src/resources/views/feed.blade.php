<x-app-layout>
    <div class="py-12" x-data="{ openModalWhats: {{ $showZapModal ? 'true' : 'false' }} }" >
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">
                    <div class="col-span-full flex items-center justify-between mb-4">
                        <h1 class="text-3xl font-bold text-white">Comunidade</h1>

                        <x-primary-button class="mb-4" @click="openFormPostModal = true">
                            <i class="fas fa-plus mr-2"></i>
                            {{ __('Criar Post') }}
                        </x-primary-button>
                    </div>


                    <x-modals.form-post @close-modal="openFormPostModal = false" />

                    <!-- POSTS NOVOS -->
                    <div x-data="infiniteScroll('post-container', '?unseen_page=')" x-init="init()">
                        <div id="post-container">
                            @include('partials.posts', ['unseenPosts' => $unseenPosts])
                        </div>
                        <div id="loader-post-container" class="text-center my-4 text-white hidden">Carregando...</div>
                    </div>

                    <!-- POSTS VISTOS -->
                    @if(!$seenPosts->isEmpty())
                    <h2 class="text-xl font-bold mt-10">Posts que você já viu</h2>
                    <hr class="my-4 border-neutral-700">
                    <div x-data="infiniteScroll('seen-container', '?seen_page=')" x-init="init()">
                        <div id="seen-container">
                            @foreach($seenPosts as $post)
                            <x-post :post="$post" />
                            @endforeach
                        </div>
                        <div id="loader-seen-container" class="text-center my-4 text-white hidden">Carregando vistos...</div>
                    </div>
                    @endif


                </div>
            </div>
        </div>
        <x-modals.grupo-whats @close-modal="openModalWhats" />
    </div>

</x-app-layout>

<script>
    function infiniteScroll(containerId, urlPrefix) {
        return {
            page: 1,
            loading: false,
            done: false, // <- flag que impede chamadas futuras

            init() {
                window.addEventListener('scroll', () => {
                    const container = document.getElementById(containerId);
                    if (!container || this.done) return;

                    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 300 && !this.loading) {
                        this.loadMore(containerId, urlPrefix);
                    }
                });
            },

            loadMore(containerId, urlPrefix) {
                this.loading = true;
                this.page++;

                const loader = document.getElementById(`loader-${containerId}`);
                loader?.classList.remove('hidden');

                fetch(`${urlPrefix}${this.page}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    // Verifica se veio conteúdo
                    if (html.trim() === '') {
                        this.done = true; // Para chamadas futuras
                        loader?.classList.add('hidden');
                        return;
                    }

                    document.getElementById(containerId).insertAdjacentHTML('beforeend', html);
                    this.loading = false;
                    loader?.classList.add('hidden');
                })
                .catch(() => {
                    this.loading = false;
                    loader?.classList.add('hidden');
                });
            }
        }
    }
</script>

