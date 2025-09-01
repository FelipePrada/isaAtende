<x-modal name="openParticipantsModal" :width="'full'" :maxWidth="'4xl'">
    <div
        x-data="participantsModal()"
        x-on:open-participants-modal.window="setEventId($event.detail.eventId); openModal()"
        class="text-white">

        <h2 class="text-2xl font-bold mb-4 text-center">Participantes do Evento</h2>

        <a :href="'/events/' + eventId + '/users/report'" class="inline-block mb-4">
            <x-primary-button>
                <i class="fas fa-download"></i> &ensp;
                Tabela .docx
            </x-primary-button>
        </a>

        <x-text-input
            type="text"
            placeholder="Pesquisar..."
            x-model="searchTerm"
            class="w-full p-2 mb-4 text-black rounded" />

        <template x-if="filteredParticipants.length > 0">
            <table class="w-full text-left text-white mb-4">
                <thead class="hidden md:table-header-group">
                    <tr>
                        <th class="p-2">Ticket</th>
                        <th class="p-2">Nome</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Telefone</th>
                        <th class="p-2">CPF</th>
                        <th class="p-2">Presença</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="participant in filteredParticipants" :key="participant.id">
                        <tr class="border-t border-gray-700 block md:table-row mb-4 md:mb-0">
                            <td class="p-2 block md:table-cell">
                                <span class="font-semibold md:hidden">Ticket:</span>
                                <span x-text="participant.ticket"></span>
                            </td>
                            <td class="p-2 block md:table-cell">
                                <span class="font-semibold md:hidden">Nome:</span>
                                <span x-text="participant.name"></span>
                            </td>
                            <td class="p-2 block md:table-cell">
                                <span class="font-semibold md:hidden">Email:</span>
                                <span x-text="participant.email"></span>
                            </td>
                            <td class="p-2 block md:table-cell">
                                <span class="font-semibold md:hidden">Telefone:</span>
                                <span x-text="participant.phone"></span>
                            </td>
                            <td class="p-2 block md:table-cell">
                                <span class="font-semibold md:hidden">CPF:</span>
                                <span x-text="participant.cpf"></span>
                            </td>
                            <td class="p-2 block md:table-cell md:text-center">
                                <span class="font-semibold md:hidden">Presença:</span>
                                <input
                                    type="checkbox"
                                    :checked="participant.present"
                                    @change="togglePresence(participant)"
                                    class="form-checkbox text-terracota-500">
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </template>

        <template x-if="filteredParticipants.length == 0">
            <p class="text-gray-400 text-center">Nenhum participante encontrado.</p>
        </template>
    </div>
</x-modal>

<script>
    function participantsModal() {
        return {
            participants: [],
            searchTerm: '',
            eventId: null,
            isActive: false,
            setEventId(id) {
                this.eventId = id;
            },
            openModal() {
                this.fetchParticipants();
                this.$dispatch('open-modal', 'openParticipantsModal');
                this.openParticipantsModal = true;
            },
            fetchParticipants() {
                if (!this.eventId) return;
                fetch(`/events/${this.eventId}/participants`)
                    .then(res => res.json())
                    .then(data => {
                        this.participants = data.participants;
                        this.isActive = data.is_active;
                    });
            },
            togglePresence(participant) {
                fetch(`/events/${this.eventId}/toggle-presence`, {
                    method: 'POST',
                    body: JSON.stringify({
                        user_id: participant.id
                    }),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(() => {
                    participant.present = !participant.present;
                });
            },
            get filteredParticipants() {
                if (!this.searchTerm) return this.participants;

                const term = this.searchTerm.toLowerCase();
                return this.participants.filter(p =>
                    p.ticket.toLowerCase().includes(term) ||
                    p.name.toLowerCase().includes(term) ||
                    p.email.toLowerCase().includes(term) ||
                    p.cpf.toLowerCase().includes(term)
                );
            },
            close() {
                this.$dispatch('close-modal', 'openParticipantsModal');
            }
        }
    }
</script>