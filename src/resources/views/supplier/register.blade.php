<x-guest-layout>
    <form method="POST" action="{{ route('supplier.store', ['token' => $token]) }}">
        @csrf

        <input type="hidden" name="type" value="{{ $type }}">

        <div>
            <x-input-label for="name" :value="__('Nome *')" class="text-white" />
            <x-text-input id="name" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="address" :value="__('Endereço *')" class="text-white" />
            <x-text-input id="address" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="address" :value="old('address')" required />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email *')" class="text-white" />
            <x-text-input id="email" class="block mt-1 w-full bg-gray-900 border-gray-700" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        @if($type === 'fornecedor')
        <div class="mt-4">
            <x-input-label for="cnpj" :value="__('CNPJ *')" class="text-white" />
            <x-text-input id="cnpj" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="cnpj" :value="old('cnpj')" required />
            <x-input-error :messages="$errors->get('cnpj')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="contact_email" :value="__('Email para contato')" class="text-white" />
            <x-text-input id="contact_email" class="block mt-1 w-full bg-gray-900 border-gray-700" type="email" name="contact_email" :value="old('contact_email')" />
            <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <b>Informações de Contato 1</b>
        </div>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_1" :value="__('Nome *')" class="text-white" />
                <x-text-input id="name_contact_1" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name_contact_1" :value="old('name_contact_1')" required />
                <x-input-error :messages="$errors->get('name_contact_1')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="whatsapp_1" :value="__('Whatsapp *')" class="text-white" />
                <x-text-input id="whatsapp_1" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="whatsapp_1" :value="old('whatsapp_1')" required />
                <x-input-error :messages="$errors->get('whatsapp_1')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <b>Informações de Contato 2</b>
        </div>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_2" :value="__('Nome')" class="text-white" />
                <x-text-input id="name_contact_2" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name_contact_2" :value="old('name_contact_2')" />
                <x-input-error :messages="$errors->get('name_contact_2')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="whatsapp_2" :value="__('Whatsapp')" class="text-white" />
                <x-text-input id="whatsapp_2" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="whatsapp_2" :value="old('whatsapp_2')" />
                <x-input-error :messages="$errors->get('whatsapp_2')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <b>Informações de Contato 3</b>
        </div>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_3" :value="__('Nome')" class="text-white" />
                <x-text-input id="name_contact_3" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name_contact_3" :value="old('name_contact_3')" />
                <x-input-error :messages="$errors->get('name_contact_3')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="whatsapp_3" :value="__('Whatsapp')" class="text-white" />
                <x-text-input id="whatsapp_3" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="whatsapp_3" :value="old('whatsapp_3')" />
                <x-input-error :messages="$errors->get('whatsapp_3')" class="mt-2" />
            </div>
        </div>

        @else
        <div class="mt-4">
            <x-input-label for="cpf_cnpj" :value="__('CPF ou CNPJ *')" class="text-white" />
            <x-text-input id="cpf_cnpj" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="cpf_cnpj" :value="old('cpf_cnpj')" required />
            <x-input-error :messages="$errors->get('cpf_cnpj')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('Whatsapp para contato *')" class="text-white" />
            <x-text-input id="phone" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="phone" :value="old('phone')" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>
        @endif

        <div class="mt-4">
            <x-input-label for="socials" :value="__('Instagram')" class="text-white" />
            <x-text-input id="socials"
                class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="socials" :value="old('socials')" />
            <x-input-error :messages="$errors->get('socials')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Senha *')" class="text-white" />
            <x-text-input id="password" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirme a senha *')" class="text-white" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4 gap-4">
            <a class="underline text-sm text-white hover:text-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-terracota-500" href="/">
                {{ __('Voltar') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Cadastrar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        ['phone', 'whatsapp_1', 'whatsapp_2', 'whatsapp_3'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                new Inputmask('(99) 99999-9999', {
                    placeholder: ''
                }).mask(el);
            }
        });

        const cnpj = document.getElementById('cnpj');
        if (cnpj) {
            new Inputmask('99.999.999/9999-99', {
                placeholder: ''
            }).mask(cnpj);
        }

        const cpfCnpj = document.getElementById('cpf_cnpj');
        if (cpfCnpj) {
            Inputmask({
                mask: ['999.999.999-999', '99.999.999/9999-99'],
                keepStatic: true,
                placeholder: '',
            }).mask(cpfCnpj);
        }
    });
</script>