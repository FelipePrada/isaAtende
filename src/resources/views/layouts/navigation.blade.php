<nav x-data="navbar()" class="backdrop-blur-sm bg-terracota-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <!-- Logo -->
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('feed')" :active="request()->routeIs('feed')">
                        {{ __('Feed') }}
                    </x-nav-link>
                    <x-nav-link :href="route('events.index')" :active="request()->routeIs('events.index')">
                        {{ __('Eventos') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/' . Auth::user()->slug)" :active="request()->routeIs('profile.show')">
                        {{ __('Perfil/Planos') }}
                    </x-nav-link>
                    @if (!auth()->user()?->isSupplier())
                    <x-nav-link :href="'https://chat.whatsapp.com/Cijf6ivTX5MHFsSljq3maV'" :target="'_blank'">
                        {{ __('Grupo Whatsapp') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Search Bar -->
            <div class="w-full px-4 sm:w-[40%] max-w-full sm:max-w-[40%] relative sm:ml-10" @click.outside="results = []; isSearching = false">
                <input
                    type="text"
                    x-model="query"
                    @input="searchUser()"
                    @focus="isSearching = true"
                    class="w-full px-4 py-2 bg-transparent text-gray-800 border-0 border-b-2 border-gray-200 focus:outline-none focus:border-b-terracota-400 focus:ring-0 focus:shadow-none"
                    placeholder="Pesquisar" />
                <div
                    x-show="results.length > 0"
                    x-transition
                    class="fixed z-50 max-w-full w-full sm:max-w-[50vw] sm:w-[50vw] left-1/2 -translate-x-1/2 mt-2 bg-gray-900 rounded-lg shadow-lg max-h-[60vh] overflow-auto custom-scroll"
                    style="top: 4rem;">

                    <template x-for="user in results" :key="user.id">
                        <x-dropdown-link
                            x-bind:href="`/${user.slug}`"
                            class="flex items-center gap-4 p-4 hover:bg-gray-800 transition-all">
                            <img :src="user.image" alt="Foto" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <div class="text-base font-semibold text-gray-900" x-text="capitalizeFirstLetter(user.name)"></div>
                                <template x-if="user.keywords && user.keywords.length > 0">
                                    <div class="text-sm text-gray-900 mt-1">
                                        <span x-html="user.keywords.map(kw => {
                                            if (kw.toLowerCase() === user.matched_keyword?.toLowerCase()) {
                                                return `<span class='text-terracota-600 font-semibold'>${kw}</span>`;
                                            }
                                            return kw;
                                        }).join(', ')"></span>
                                    </div>
                                </template>
                            </div>
                        </x-dropdown-link>
                    </template>

                </div>

                <template x-if="results.length === 0 && query.length > 3 && isSearching">
                    <div class="fixed z-50 max-w-full w-full sm:max-w-[50vw] sm:w-[50vw] left-1/2 -translate-x-1/2 mt-2 bg-gray-900 rounded-lg shadow-lg max-h-[60vh] overflow-auto"
                        style="top: 4rem;">
                        <div class="text-base font-semibold text-gray-900 h-20 flex items-center justify-center">
                            Nenhum usuário encontrado
                        </div>
                    </div>
                </template>

            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent leading-4 font-medium rounded-md text-gray-800 hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <img
                                src="{{ Auth::user()->image_path ? asset('storage/' . Auth::user()->image_path) : asset('img/default-user.png') }}"
                                alt="{{ Auth::user()->name }}"
                                class="w-8 h-8 rounded-full object-cover mr-2">


                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>

                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Configurações') }}
                        </x-dropdown-link>

                        @if(auth()->user()?->isAdmin())
                        <x-dropdown-link :href="route('admin.index')">
                            {{ __('Painel Admin') }}
                        </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Sair') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div x-data="notificationDropdown()" class="relative flex items-center text-gray-900">
                <button @click="toggle()" class="relative">
                    <i class="fas fa-bell"></i>
                    @if(auth()->user()->unreadNotifications->count())
                    <span x-show="showBadge" class="absolute -top-1 -right-1 bg-red-500 rounded-full text-xs px-1">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                    @endif
                </button>

                @php
                $allNotifications = auth()->user()->notifications()->limit(15)->get();
                @endphp

                <div
                    x-show="open"
                    x-transition
                    @click.outside="close()"
                    id="notificationDropdown"
                    class="absolute top-full right-0 mt-2 w-[80vw] sm:w-96 bg-gray-900 rounded shadow-lg max-h-96 overflow-y-auto z-50 custom-scroll"
                    style="display: none;"
                >
                    @forelse($allNotifications as $notification)
                    <div class="p-2 border-b border-gray-950 transition duration-150 cursor-pointer flex items-center gap-2 divs-notification
                        hover:bg-gray-950 {{ $notification->read_at ? 'text-gray-900' : 'text-gray-900 font-semibold' }}"
                        @click="handleClick({{ $notification->data['post_id'] ?? 'null' }}, '{{ $notification->data['slug'] ?? 'null' }}')">

                        <img src="{{ $notification->data['user_image'] ?? asset('img/default-user.png') }}"
                            class="w-8 h-8 rounded-full object-cover mt-1" alt="Foto">

                        <div class="text-sm leading-snug">
                            <b>{{ $notification->data['sender_name'] ?? '' }}</b> {{ $notification->data['message'] }}
                        </div>
                    </div>
                    @empty
                    <div class="p-2 text-center text-gray-500">Sem notificações</div>
                    @endforelse
                </div>
            </div>


            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-800 hover:text-gray-300 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-300 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('feed')" :active="request()->routeIs('feed')">
                {{ __('Feed') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.index')">
                {{ __('Eventos') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/' . Auth::user()->slug)" :active="request()->routeIs('profile.show')">
                {{ __('Perfil/Planos') }}
            </x-responsive-nav-link>
            @if (!auth()->user()?->isSupplier())
            <x-responsive-nav-link :href="'https://chat.whatsapp.com/Cijf6ivTX5MHFsSljq3maV'" :target="'_blank'">
                {{ __('Grupo Whatsapp') }}
            </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <a href="{{ url('/' . Auth::user()->slug) }}">
                <div class="px-4 flex items-center gap-3">
                    <img
                        src="{{ Auth::user()->image_path ? asset('storage/' . Auth::user()->image_path) : asset('img/default-user.png') }}"
                        alt="{{ Auth::user()->name }}"
                        class="w-10 h-10 rounded-full object-cover">


                    <div>
                        <div class="font-medium text-base text-gray-300">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-gray-800">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </a>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Configurações') }}
                </x-responsive-nav-link>

                @if(auth()->user()?->isAdmin())
                <x-responsive-nav-link :href="route('admin.index')">
                    {{ __('Painel Admin') }}
                </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Sair') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Alpine Search Script -->
<script>
    function navbar() {
        return {
            // Hambúrguer
            open: false,

            // Busca
            query: '',
            results: [],
            isSearching: false,

            searchUser() {
                if (this.query.length > 2) {
                    fetch(`/pesquisa/usuario?q=${this.query}`)
                        .then(res => res.json())
                        .then(data => this.results = data)
                        .catch(() => this.results = []);
                } else {
                    this.results = [];
                }
            },
            capitalizeFirstLetter(string) {
                return string.charAt(0).toUpperCase() + string.slice(1);
            }
        }
    }

    function notificationDropdown() {
        return {
            open: false,
            showBadge: {{auth()->user()->unreadNotifications->count() ? 'true' : 'false'}},
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    fetch('{{ route("notifications.read") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                    }).then(res => {
                        if (res.ok) {
                            this.showBadge = false;
                        }
                    });
                }
            },

            close() {
                this.open = false;
            },

            handleClick(postId, userSlug) {
                this.close();
                if (postId) {
                    openPost(postId);
                } else {
                    window.location.href = `/${userSlug}`;
                }
                $(".divs-notification").removeClass('text-gray-900', 'font-semibold');
                $(".divs-notification").addClass('text-gray-900');
            }
        }
    }
</script>