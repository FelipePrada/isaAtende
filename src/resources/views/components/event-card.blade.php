@props(['event', 'showAdminButtons' => true])

<div class="bg-black/40 rounded-xl shadow-md overflow-hidden cursor-pointer"
    @click="openEventoModal = true; $dispatch('edit-event', {{ $event->toJson() }})">

    @if ($event->image_path)
    <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
    @endif

    <div class="p-4">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-xl font-bold text-white">{{ $event->name }}</h3>

            <div class="flex space-x-2">
                <button @click.stop="openFormRepostModal = true; $dispatch('repost', { ...{{ $event->toJson() }}, type: 'event' })"
                    class="text-white hover:text-terracota-500">
                    <i class="fas fa-share"></i>
                </button>
                @if($showAdminButtons && auth()->user()?->isAdmin())
                <button
                    @click.stop="$dispatch('open-participants-modal', { eventId: {{ $event->id }} })"
                    class="text-white hover:text-terracota-500"
                    title="Ver participantes">
                    <i class="fas fa-eye"></i>
                </button>
                <!-- Editar -->
                <button @click.stop="openFormEventoModal = true; $dispatch('edit-event', {{ $event->toJson() }})"
                    class="text-white hover:text-terracota-500">
                    <i class="fas fa-edit"></i>
                </button>

                <!-- Excluir -->
                <form method="POST"
                    action="{{ route('events.destroy', $event) }}"
                    onsubmit="return confirm('Tem certeza que deseja excluir este evento?');"
                    @click.stop>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-300" title="Excluir">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>

        <p class="text-gray-400 text-sm mb-1">
            📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}
        </p>
        @if($event->ticket_quantity > 0 && $event->is_active)
        <p class="text-gray-400 text-sm">
            🎟 {{ $event->ticket_quantity }} ingressos restantes
        </p>
        @endif
        <p class="text-gray-400 text-sm mb-1">
            📍
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->location) }}"
                target="_blank"
                class="underline"
                @click.stop>
                {{ $event->location }}
            </a>
        </p>
    </div>
</div>