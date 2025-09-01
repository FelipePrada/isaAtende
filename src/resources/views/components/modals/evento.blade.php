@props(['open' => false])

<x-modal name="openEventoModal">
    <div x-data="eventForm()" x-init="init()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" @click="openEventoModal = false">
        <div class="bg-white rounded-lg max-w-4xl w-full overflow-hidden text-gray-800" @click.stop>
            <!-- Header -->
            <div class="relative">
                <template x-if="form.image_path">
                    <img
                        :src="`/storage/${form.image_path}`"
                        alt=""
                        class="w-full h-64 object-cover">
                </template>
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end px-6 py-4">
                    <div>
                        <h2 class="text-3xl font-bold text-white" x-text="form.name"></h2>
                        <p class="text-white" x-text="`📅 ${formatDate(form.event_date)}`"></p>
                        <p class="text-white" x-show="form.is_active && form.ticket_quantity > 0" x-text="`🎟 ${form.ticket_quantity} ingressos restantes`"></p>
                        <a :href="`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(form.location)}`" target="_blank">
                            <p class="text-indigo-200" x-text="`📍 ${form.location}`"></p>
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Descrição do evento</h3>
                <p class="text-gray-700 whitespace-pre-line" x-text="form.description"></p>
                <!-- <span
                    x-show="!form.can_register && !form.is_registered"
                    class="bg-terracota-100 text-terracota-800 p-3 rounded my-4 block">
                    Você faltou em um evento anterior. Segundo as regras da comunidade, você não pode participar deste evento.
                    Mantenha sua frequência nos eventos para ter sua entrada sempre liberada. Obrigado ❤️
                </span> -->
                <span
                    x-show="!form.can_register && !form.is_registered"
                    class="bg-terracota-100 text-terracota-800 p-3 rounded my-4 block">
                    Você ja retirou ingresso para esse evento, ou você faltou no evento anterior e, pelas regras da comunidade, não pode retirar ingresso para este evento. Mantenha sua frequência nos eventos para ter sua entrada sempre liberada. Obrigado ❤️
                </span>

                <div class="mt-6 flex justify-end">
                    @if (!auth()->user()?->isSupplier())
                    <template x-if="form.is_active && form.ticket_quantity > 0">
                        <form
                            :action="`/eventos/${form.id}/registrar`"
                            method="POST"
                            @submit.prevent="if (!form.is_registered) $el.submit()">
                            @csrf
                            <x-primary-button
                                x-bind:disabled="form.is_registered || !form.can_register"
                                x-bind:title="form.is_registered 
                                    ? 'Você já se registrou nesse evento.' 
                                    : (!form.can_register 
                                        ? 'Você não pode reservar este evento porque já reservou outro dia.' 
                                        : '')"
                                type="submit">
                                <span x-text="form.is_registered ? 'Já reservado' : 'Reservar'"></span>
                            </x-primary-button>
                        </form>
                    </template>
                    <template x-if="form.ticket_quantity <= 0">
                        <x-primary-button disabled>
                            Ingressos esgotados
                        </x-primary-button>
                    </template>
                    @else
                    <a href="https://wa.me/5548999945233?text=Quero%20marcar%20um%20cafezinho!" target="_blank">
                        <x-primary-button>
                            Quero marcar um cafezinho!
                        </x-primary-button>
                    </a>
                    @endif

                    <x-secondary-button class="ml-4" @click="openEventoModal = false">
                        {{ __('Fechar') }}
                    </x-secondary-button>
                </div>
            </div>
        </div>
    </div>
</x-modal>

<script>
    function register(eventId) {
        fetch(`/eventos/${eventId}/registrar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            })
            .then(response => {
                if (!response.ok) throw new Error('Erro ao reservar.');
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: data.error,
                            type: 'error'
                        }
                    }));
                } else {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: data.message || 'Reserva realizada com sucesso!',
                            type: 'success'
                        }
                    }));
                }

            })
            .catch(error => {
                const message = error?.message || error?.error || 'Erro ao reservar.';
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        message: message,
                        type: 'error'
                    }
                }));
            });
    }

    function eventForm() {
        return {
            form: {
                id: null,
                name: '',
                event_date: '',
                ticket_quantity: '',
                location: '',
                image_path: '',
                is_active: true,
                is_registered: false,
                can_register: true,
            },
            formatDate(dateStr) {
                if (!dateStr) return '';
                const [year, month, day] = dateStr.split('-');
                return `${day}/${month}/${year}`;
            },
            init() {
                window.addEventListener('edit-event', (e) => {
                    const data = {
                        ...e.detail
                    };
                    if (data.event_date) {
                        const date = new Date(data.event_date);
                        const yyyy = date.getFullYear();
                        const mm = String(date.getMonth() + 1).padStart(2, '0');
                        const dd = String(date.getDate()).padStart(2, '0');
                        data.event_date = `${yyyy}-${mm}-${dd}`;
                    }
                    this.form = {
                        ...this.form,
                        ...data
                    };
                    this.$dispatch('openFormEventoModal');
                });

                window.addEventListener('create-event', () => {
                    if(!this.form) {
                        this.form = {
                            id: null,
                            name: '',
                            event_date: '',
                            ticket_quantity: '',
                            location: '',
                            image_path: '',
                            is_active: true,
                        };
                    }
                    this.$dispatch('openFormEventoModal');
                });
            },
        };
    }
</script>