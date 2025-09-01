<x-app-layout>
    <div class="w-full mx-auto p-6 mt-8 text-terracota-800 min-h-screen">
        <div class="flex flex-col md:flex-row md:justify-between">

            <aside class="md:w-1/3 flex flex-col items-center text-center mb-12">
                <img
                    src="{{ $user->image_url }}"
                    alt="{{ $user->name }}"
                    class="mx-auto cursor-zoom-in"
                    style="width: 8rem; height: 8rem; object-fit: cover; border-radius: 9999px;"
                    @click="$store.imageModal.open($event, '{{ $user->image_path ? asset('storage/' . $user->image_path) : asset('img/default-user.png') }}')" />
                <div class="my-2">
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    @if(auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="text-sm text-indigo-400 hover:underline">
                        <i class="fa fa-user-edit"></i>
                        Editar informações do perfil
                    </a>
                    @endif
                </div>
                <div>
                    <p class="text-sm text-terracota-400">
                        <i class="fa fa-door-open"></i>
                        Entrou em {{ $user->created_at->translatedFormat('M/Y') }}
                    </p>
                </div>

                <div class="mt-4 text-left px-6 w-full max-w-xs space-y-2 break-words">
                    <h2 class="text-md font-bold">Contatos:</h2>

                    @if(!empty($user->phone))
                    <p class="text-sm text-terracota-400">
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $user->phone) }}" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 hover:underline">
                            <i class="fab fa-whatsapp"></i>
                            <span>{{ $user->phone }}</span>
                        </a>
                    </p>
                    @endif

                    @foreach (range(1, 3) as $i)
                    @php
                    $whatsapp = $user->{"whatsapp_{$i}"};
                    $contactName = $user->{"name_contact_{$i}"};
                    @endphp
                    @if(!empty($whatsapp))
                    <p class="text-sm text-terracota-400">
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 hover:underline">
                            <i class="fab fa-whatsapp"></i>
                            <span>{{ $contactName ? $contactName . ' - ' : '' }}{{ $whatsapp }}</span>
                        </a>
                    </p>
                    @endif
                    @endforeach

                    @if(!empty($user->contact_email))
                    <p class="text-sm text-terracota-400">
                        <a href="mailto:{{ $user->contact_email }}" class="flex items-center space-x-2 hover:underline">
                            <i class="fa fa-envelope"></i>
                            <span>{{ $user->contact_email }}</span>
                        </a>
                    </p>
                    @elseif(!empty($user->email))
                    <p class="text-sm text-terracota-400">
                        <a href="mailto:{{ $user->email }}" class="flex items-center space-x-2 hover:underline">
                            <i class="fa fa-envelope"></i>
                            <span>{{ $user->email }}</span>
                        </a>
                    </p>
                    @endif

                    @if(!empty($user->socials))
                    <p class="text-sm text-terracota-400">
                        <a href="https://instagram.com/{{ ltrim($user->socials, '@') }}" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 hover:underline">
                            <i class="fab fa-instagram"></i>
                            <span>{{ $user->socials }}</span>
                        </a>
                    </p>
                    @endif
                </div>

                @php
                $links = collect(['link_1', 'link_2', 'link_3'])->filter(fn($link) => !empty($user->$link));
                @endphp

                @if($links->isNotEmpty())
                <div class="mt-4 text-left px-6 w-full max-w-xs space-y-2 break-words">
                    <h2 class="text-md font-bold">Links Úteis:</h2>
                    @foreach ($links as $link)
                    <p class="text-sm text-terracota-400 cursor-pointer">
                        <a @click="openConfirmModal = true; window.dispatchEvent(new CustomEvent('confirm-link', { detail: { link: '{{ $user->$link }}' } }))" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 hover:underline">
                            <i class="fas fa-link"></i>
                            <span class="truncate w-full">{{ preg_replace('/^https?:\/\//', '', $user->$link) }}</span>
                        </a>
                    </p>
                    @endforeach
                </div>
                @endif

            </aside>
            <!-- Sessão de Planos (Dark Style com botões verdes e sem datas) -->
            <section class="w-full mt-12">
                <h2 class="text-2xl md:text-3xl font-bold text-terracota-800 mb-8">Planos de Supervisão</h2>

                <!-- Plano Escola -->
                <div class="bg-terracota-100 rounded-3xl p-8 shadow-xl border border-terracota-200 mb-12">
                    <h3 class="text-2xl font-bold text-terracota-800 mb-4">Escola</h3>
                    <p class="text-terracota-500 mb-6">
                        Este plano é voltado para instituições escolares, oferecendo acompanhamento completo e personalizado
                        para professores e equipes pedagógicas. O valor inclui a supervisão, materiais e relatórios.
                    </p>
                    <div class="text-3xl font-bold text-terracota-500 mb-6">R$ 199,99</div>

                    <!-- Botão -->
                    <button
                        class="plan-btn bg-green-600 p-10 text-white py-3 rounded-xl font-semibold hover:bg-green-500 transition">
                        Assinar Plano Escola
                    </button>

                    <!-- Aviso pós-assinatura -->
                    <p class="text-sm text-terracota-400 mt-4">
                        Após a assinatura, você receberá informações detalhadas sobre a plataforma utilizada, duração do encontro
                        e orientações adicionais.
                    </p>
                </div>

                <!-- Planos Pais/Cuidadores -->
                <div class="bg-terracota-100 rounded-3xl p-8 shadow-xl border border-terracota-200">
                    <h3 class="text-2xl font-bold text-terracota-800 mb-4">Pais / Cuidadores</h3>
                    <p class="text-terracota-500 mb-8">
                        Escolha o plano que melhor se adapta à sua necessidade. Cada opção inclui encontros ao vivo e suporte
                        exclusivo. Veja as diferenças abaixo:
                    </p>

                    <div class="grid gap-8 md:grid-cols-3">
                        <!-- Premium -->
                        <div class="bg-terracota-50 rounded-2xl p-6 shadow hover:shadow-lg transition">
                            <h4 class="text-xl font-bold text-terracota-800 mb-2">Premium</h4>
                            <div class="text-2xl font-bold text-terracota-500 mb-4">R$ 39,90</div>
                            <p class="text-terracota-500 mb-6">Plano inicial com supervisões mensais e suporte básico.</p>

                            <button
                                class="plan-btn w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-800 transition-colors duration-300">
                                Assinar Premium
                            </button>
                        </div>

                        <!-- Plus -->
                        <div class="bg-terracota-50 rounded-2xl p-6 shadow hover:shadow-lg transition">
                            <h4 class="text-xl font-bold text-terracota-800 mb-2">Plus</h4>
                            <div class="text-2xl font-bold text-terracota-500 mb-4">R$ 69,90</div>
                            <p class="text-terracota-500 mb-6">Inclui encontros quinzenais, suporte estendido e materiais extras.</p>

                            <button
                                class="plan-btn w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-800 transition-colors duration-300">
                                Assinar Plus
                            </button>
                        </div>

                        <!-- Avançado -->
                        <div class="bg-terracota-50 rounded-2xl p-6 shadow hover:shadow-lg transition">
                            <h4 class="text-xl font-bold text-terracota-800 mb-2">Avançado</h4>
                            <div class="text-2xl font-bold text-terracota-500 mb-4">R$ 119,90</div>
                            <p class="text-terracota-500 mb-6">Supervisão semanal com suporte completo e relatórios personalizados.</p>

                            <button
                                class="plan-btn w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-800 transition-colors duration-300">
                                Assinar Avançado
                            </button>
                        </div>
                    </div>

                    <!-- Aviso pós-assinatura -->
                    <p class="text-sm text-terracota-400 mt-6">
                        Após a assinatura, você receberá informações detalhadas sobre a plataforma utilizada, duração do encontro
                        e orientações adicionais.
                    </p>
                </div>
            </section>


        </div>
    </div>
</x-app-layout>

<script>
    const botoes = document.querySelectorAll(".plan-btn");

    botoes.forEach(botao => {
        botao.addEventListener("mouseover", () => {
            botao.style.backgroundColor = "#065f46"; // verde escuro
        });

        botao.addEventListener("mouseout", () => {
            botao.style.backgroundColor = "#16a34a"; // verde padrão (green-600)
        });
    });

    function keywordsComponent(initialKeywords = []) {
        return {
            keywords: initialKeywords,
            newKeyword: '',
            suggestions: [],
            fetchSuggestions() {
                this.debouncedFetchSuggestions();
            },
            async _fetchSuggestions() {
                if (this.newKeyword.length < 2) {
                    this.suggestions = [];
                    return;
                }

                try {
                    const res = await fetch(`{{ route('keywords.search') }}?term=${encodeURIComponent(this.newKeyword)}`);
                    if (res.ok) {
                        this.suggestions = await res.json();
                    }
                } catch (e) {
                    console.error('Erro ao buscar sugestões:', e);
                }
            },
            async saveKeywords() {
                await fetch(`{{ route('profile.updateKeywords') }}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        keywords: this.keywords
                    }),
                });
            },
            async addKeyword(keyword = null) {
                const kw = (keyword ?? this.newKeyword).trim().toLowerCase();

                if (!kw) return; // evita keywords vazias

                if (this.keywords.length >= 10) {
                    // dispara o evento para mostrar a notificação
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: 'Você só pode adicionar até 10 palavras-chave.',
                            type: 'error'
                        }
                    }));
                    this.newKeyword = '';
                    this.suggestions = [];
                    return;
                }

                if (!this.keywords.includes(kw)) {
                    this.keywords.push(kw);
                    await this.saveKeywords();
                }

                this.newKeyword = '';
                this.suggestions = [];
            },

            async removeKeyword(index) {
                this.keywords.splice(index, 1);
                await this.saveKeywords();
            },
            debouncedFetchSuggestions: null,
            init() {
                this.debouncedFetchSuggestions = debounce(() => this._fetchSuggestions(), 300);
            }
        };
    }

    // Função debounce
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    function infiniteScroll(containerId, urlPrefix) {
        return {
            page: 1,
            loading: false,
            done: false,
            init() {
                window.addEventListener('scroll', () => {
                    if (this.done) return;

                    const container = document.getElementById(containerId);
                    if (!container) return;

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
                        if (html.trim() === '') {
                            this.done = true;
                            loader?.classList.add('hidden');
                            return;
                        }

                        document.getElementById(containerId).insertAdjacentHTML('beforeend', html);
                        this.loading = false;
                        loader?.classList.add('hidden');
                    });
            }
        }
    }
</script>