@props(['open' => false])

<x-modal name="openFormEventoModal">
    <div x-data="eventForm()" x-init="init()" class="text-white">
        <h2 class="text-2xl font-bold mb-4 text-center" x-text="form.id ? 'Editar Evento' : 'Cadastrar Evento'"></h2>

        <form :action="form.id ? '{{ url('eventos') }}/' + form.id : '{{ route('events.store') }}'" method="POST" enctype="multipart/form-data">
            <template x-if="form.id">
                <input type="hidden" name="_method" value="PUT">
            </template>
            @csrf

            <div>
                <x-input-label for="name" :value="__('Nome *')" class="text-white" />
                <x-text-input id="name" x-model="form.name" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="image" x-text="form.id ? 'Imagem do evento' : 'Imagem do evento *'" class="text-white" />

                <input id="image" type="file" name="image" accept="image/*"
                    class="block mt-1 w-full text-white bg-gray-900 border border-gray-700 rounded-md shadow-sm" x-bind:required="!form.id" />
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="event_date" :value="__('Data do evento *')" class="text-white" />
                    <x-text-input id="event_date" x-model="form.event_date" class="block mt-1 w-full bg-gray-900 border-gray-700" type="date" name="event_date" required />
                    <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="ticket_quantity" :value="__('Qtd. de ingressos *')" class="text-white" />
                    <x-text-input
                        id="ticket_quantity"
                        x-model="form.ticket_quantity"
                        x-bind:disabled="!form.is_active"
                        class="block mt-1 w-full bg-gray-900 border-gray-700"
                        type="number"
                        name="ticket_quantity"
                        required />
                    <x-input-error :messages="$errors->get('ticket_quantity')" class="mt-2" />
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="location" :value="__('Localização *')" class="text-white" />
                <x-text-input id="location" x-model="form.location" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="location" required />
                <x-input-error :messages="$errors->get('location')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="description" :value="__('Descrição do evento *')" class="text-white" />
                <textarea x-model="form.description" id="description" name="description" class="block mt-1 w-full border-gray-300 bg-gray-900 border-gray-700 text-white rounded-md shadow-sm focus:border-terracota-500 focus:ring-terracota-500" rows="2">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="mt-4 flex items-center">
                <x-input-label for="is_active" :value="__('Ativo?')" class="text-white" />
                <input type="hidden" name="is_active" value="0">
                <input
                    id="is_active"
                    type="checkbox"
                    name="is_active"
                    x-model="form.is_active"
                    value="1"
                    class="ml-2" />
            </div>

            <div x-effect="if(!form.is_active) form.ticket_quantity = null"></div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button class="ml-4">
                    <span x-text="form.id ? 'Atualizar' : 'Cadastrar'"></span>
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>