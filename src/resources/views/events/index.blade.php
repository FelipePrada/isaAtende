<x-app-layout>
    <div class="py-12" x-data="{ openFormEventoModal: false, openParticipantsModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-neutral-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">
                    <!-- Eventos Abertos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="col-span-full flex items-center justify-between mb-4">
                            <h1 class="text-3xl font-bold text-white">Abertos</h1>

                            @if (auth()->user()?->isAdmin())
                            <x-primary-button @click="openFormEventoModal = true; $dispatch('create-event')">
                                <i class="fas fa-plus mr-2"></i>
                                {{ __('Criar Evento') }}
                            </x-primary-button>
                            @endif
                        </div>
                        @forelse ($futureActiveEvents as $event)
                        <x-event-card :event="$event" />
                        @empty
                        <p class="text-gray-400 col-span-full">Nenhum evento aberto no momento.</p>
                        @endforelse
                    </div>

                    <!-- Eventos Futuros -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
                        <div class="col-span-full">
                            <h1 class="text-3xl font-bold text-white">Eventos Futuros</h1>
                        </div>
                        @forelse ($futureInactiveEvents as $event)
                        <x-event-card :event="$event" />
                        @empty
                        <p class="text-gray-400 col-span-full">Nenhum evento aberto no momento.</p>
                        @endforelse
                    </div>

                    <!-- Eventos Anteriores -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
                        <div class="col-span-full">
                            <h1 class="text-3xl font-bold text-white">Eventos Anteriores</h1>
                        </div>
                        @forelse ($pastEvents as $event)
                        <x-event-card :event="$event" />
                        @empty
                        <p class="text-gray-400 col-span-full">Nenhum evento anterior encontrado.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal de Form do Evento -->
        <x-modals.form-evento @close-modal="openFormEventoModal = false" />

        <x-modals.form-repost @close-modal="openFormRepostModal = false" />

        <x-modals.show-event @close-modal="openParticipantsModal = false" />
    </div>
</x-app-layout>