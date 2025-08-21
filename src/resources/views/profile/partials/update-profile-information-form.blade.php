@php
const ADMIN = 1;
const ARQUITETA = 2;
const PRESTADOR = 3;
const FORNECEDOR = 4;
@endphp

<section>
    <header>
        <h2 class="text-lg font-medium text-amber-600">
            {{ __('Informações do Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-100">
            {{ __("Visualize/atualize as informações da sua conta.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Nome')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('E-mail')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="email" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
        </div>

        @if(in_array($user->profile_id, [ADMIN, ARQUITETA]))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="cpf" :value="__('CPF *')" class="text-white" />
                <x-text-input id="cpf" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="cpf" :value="old('cpf', $user->cpf)" required autocomplete="username" />
                <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
            </div>

            <div x-data="birthdateValidation('{{ old('birthdate', \Illuminate\Support\Carbon::parse($user->birthdate)->format('d/m/Y')) }}')">
                <x-input-label for="birthdate" :value="__('Data de nascimento *')" class="text-white" />
                <x-text-input id="birthdate" name="birthdate" type="text" class="block mt-1 w-full bg-gray-900 border-gray-700" placeholder="dd/mm/aaaa" x-model="value" x-on:input="applyMask" x-on:blur="validate" />
                <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
                <template x-if="error">
                    <span class="text-red-500 text-sm" x-text="error"></span>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="phone" :value="__('Telefone *')" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" required />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <x-input-label for="socials" :value="__('Instagram')" />
                <x-text-input id="socials" name="socials" type="text" class="mt-1 block w-full" :value="old('socials', $user->socials)" />
                <x-input-error class="mt-2" :messages="$errors->get('socials')" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="link_1" :value="__('Link')" />
            <x-text-input id="link_1" name="link_1" type="text" class="mt-1 block w-full" :value="old('link_1', $user->link_1)" />
            <x-input-error class="mt-2" :messages="$errors->get('link_1')" />
        </div>

        <div>
            <x-input-label for="to_learn" :value="__('O que eu quero aprender?')" />
            <textarea id="to_learn" name="to_learn" class="block mt-1 w-full border-gray-300 bg-transparent border-white/20 text-white rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500" rows="2">{{ old('to_learn', $user->to_learn) }}</textarea>
            <x-input-error :messages="$errors->get('to_learn')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="to_teach" :value="__('O que eu posso ensinar?')" />
            <textarea id="to_teach" name="to_teach" class="block mt-1 w-full border-gray-300 bg-transparent border-white/20 text-white rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500" rows="2">{{ old('to_teach', $user->to_teach) }}</textarea>
            <x-input-error :messages="$errors->get('to_teach')" class="mt-2" />
        </div>
        @endif

        @if($user->profile_id === FORNECEDOR)
        <div class="mt-4">
            <x-input-label for="address" :value="__('Endereço *')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" required />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="mt-4">
            <div>
                <x-input-label for="cnpj" :value="__('CNPJ *')" />
                <x-text-input id="cnpj" name="cnpj" type="text" class="mt-1 block w-full" :value="old('cnpj', $user->cnpj)" required />
                <x-input-error class="mt-2" :messages="$errors->get('cnpj')" />
            </div>
        </div>

        <div class="text-white">
            <b>Informações de Contato 1</b>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_1" :value="__('Nome *')" />
                <x-text-input id="name_contact_1" name="name_contact_1" type="text" class="mt-1 block w-full" :value="old('name_contact_1', $user->name_contact_1)" required />
                <x-input-error class="mt-2" :messages="$errors->get('name_contact_1')" />
            </div>

            <div>
                <x-input-label for="whatsapp_1" :value="__('Whatsapp *')" />
                <x-text-input id="whatsapp_1" name="whatsapp_1" type="text" class="mt-1 block w-full" :value="old('whatsapp_1', $user->whatsapp_1)" required />
                <x-input-error class="mt-2" :messages="$errors->get('whatsapp_1')" />
            </div>
        </div>

        <div class="text-white">
            <b>Informações de Contato 2</b>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_2" :value="__('Nome')" />
                <x-text-input id="name_contact_2" name="name_contact_2" type="text" class="mt-1 block w-full" :value="old('name_contact_2', $user->name_contact_2)" />
                <x-input-error class="mt-2" :messages="$errors->get('name_contact_2')" />
            </div>

            <div>
                <x-input-label for="whatsapp_2" :value="__('Whatsapp')" />
                <x-text-input id="whatsapp_2" name="whatsapp_2" type="text" class="mt-1 block w-full" :value="old('whatsapp_2', $user->whatsapp_2)" />
                <x-input-error class="mt-2" :messages="$errors->get('whatsapp_2')" />
            </div>
        </div>

        <div class="text-white">
            <b>Informações de Contato 3</b>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name_contact_3" :value="__('Nome')" />
                <x-text-input id="name_contact_3" name="name_contact_3" type="text" class="mt-1 block w-full" :value="old('name_contact_3', $user->name_contact_3)" />
                <x-input-error class="mt-2" :messages="$errors->get('name_contact_3')" />
            </div>

            <div>
                <x-input-label for="whatsapp_3" :value="__('Whatsapp')" />
                <x-text-input id="whatsapp_3" name="whatsapp_3" type="text" class="mt-1 block w-full" :value="old('whatsapp_3', $user->whatsapp_3)" />
                <x-input-error class="mt-2" :messages="$errors->get('whatsapp_3')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="contact_email" :value="__('Email para contato')" />
                <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full" :value="old('contact_email', $user->contact_email)" />
                <x-input-error class="mt-2" :messages="$errors->get('contact_email')" />
            </div>

            <div>
                <x-input-label for="socials" :value="__('Instagram')" />
                <x-text-input id="socials" name="socials" type="text" class="mt-1 block w-full" :value="old('socials', $user->socials)" />
                <x-input-error class="mt-2" :messages="$errors->get('socials')" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="link_1" :value="__('Link 1')" />
            <x-text-input id="link_1" name="link_1" type="text" class="mt-1 block w-full" :value="old('link_1', $user->link_1)" />
            <x-input-error class="mt-2" :messages="$errors->get('link_1')" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_2" :value="__('Link 2')" />
            <x-text-input id="link_2" name="link_2" type="text" class="mt-1 block w-full" :value="old('link_2', $user->link_2)" />
            <x-input-error class="mt-2" :messages="$errors->get('link_2')" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_3" :value="__('Link 3')" />
            <x-text-input id="link_3" name="link_3" type="text" class="mt-1 block w-full" :value="old('link_3', $user->link_3)" />
            <x-input-error class="mt-2" :messages="$errors->get('link_3')" />
        </div>

        @elseif($user->profile_id === PRESTADOR)
        <div class="mt-4">
            <x-input-label for="address" :value="__('Endereço *')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" required />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="mt-4">
            <x-input-label for="cpf_cnpj" :value="__('CPF ou CNPJ *')" />
            <x-text-input id="cpf_cnpj" name="cpf_cnpj" type="text" class="mt-1 block w-full" :value="old('cpf_cnpj', $user->cpf ?? $user->cnpj)" required />
            <x-input-error class="mt-2" :messages="$errors->get('cpf_cnpj')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="phone" :value="__('Whatsapp para contato *')" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" required />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <x-input-label for="socials" :value="__('Instagram')" />
                <x-text-input id="socials" name="socials" type="text" class="mt-1 block w-full" :value="old('socials', $user->socials)" />
                <x-input-error class="mt-2" :messages="$errors->get('socials')" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="link_1" :value="__('Link')" />
            <x-text-input id="link_1" name="link_1" type="text" class="mt-1 block w-full" :value="old('link_1', $user->link_1)" />
            <x-input-error class="mt-2" :messages="$errors->get('link_1')" />
        </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Salvar') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600">{{ __('Salvo.') }}</p>
            @endif
        </div>
    </form>
</section>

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

        const cpf = document.getElementById('cpf');
        if (cpf) {
            new Inputmask('999.999.999-999', {
                placeholder: ''
            }).mask(cpf);
        }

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

        const cpfInput = document.getElementById('cpf');
        if (cpfInput) {
            cpfInput.addEventListener('blur', function() {
                const isValid = isValidCPF(cpfInput.value);
                if (!isValid) {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: 'CPF inválido!',
                            type: 'error'
                        }
                    }));
                    cpfInput.value = '';
                    cpfInput.focus();
                }
            });
        }
    });

    function isValidCPF(cpf) {
        cpf = cpf.replace(/[^\d]+/g, '');
        if (cpf.length === 0) return true;

        if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

        let soma = 0;
        for (let i = 0; i < 9; i++) soma += parseInt(cpf.charAt(i)) * (10 - i);
        let resto = 11 - (soma % 11);
        if (resto >= 10) resto = 0;
        if (resto !== parseInt(cpf.charAt(9))) return false;

        soma = 0;
        for (let i = 0; i < 10; i++) soma += parseInt(cpf.charAt(i)) * (11 - i);
        resto = 11 - (soma % 11);
        if (resto >= 10) resto = 0;

        return resto === parseInt(cpf.charAt(10));
    }
</script>