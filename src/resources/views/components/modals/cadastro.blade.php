<x-modal name="openCadastroModal">
    <h2 class="text-2xl font-bold mb-4 text-white text-center">Cadastro - Arquitetas</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nome *')" class="text-white" />
            <x-text-input id="name" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="c_email" :value="__('Email *')" class="text-white" />
            <x-text-input id="c_email" class="block mt-1 w-full bg-gray-900 border-gray-700" type="email" name="c_email" :value="old('c_email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('c_email')" class="mt-2" />
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div x-data="cpfValidation()">
                <x-input-label for="cpf" :value="__('CPF *')" class="text-white" />
                <x-text-input
                    id="cpf"
                    class="block mt-1 w-full bg-gray-900 border-gray-700"
                    type="text"
                    name="cpf"
                    :value="old('cpf')"
                    required
                    autocomplete="username"
                    x-ref="cpfInput"
                    x-on:blur="validateCPF()" />
                <x-input-error :messages="$errors->get('cpf')" class="mt-2" />

                <template x-if="cpfError">
                    <span class="text-red-500 text-sm" x-text="cpfError"></span>
                </template>
            </div>
            <div x-data="birthdateValidation()">
                <x-input-label for="birthdate" :value="__('Data de nascimento *')" class="text-white" />

                <x-text-input
                    id="birthdate"
                    name="birthdate"
                    type="text"
                    class="block mt-1 w-full bg-gray-900 border-gray-700"
                    placeholder="dd/mm/aaaa"
                    x-model="value"
                    x-on:input="applyMask"
                    x-on:blur="validate" />

                <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
                <template x-if="error">
                    <span class="text-red-500 text-sm" x-text="error"></span>
                </template>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="phone" :value="__('Telefone *')" class="text-white" />
                <x-text-input id="phone" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="phone" :value="old('phone')" required />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="socials" :value="__('Instagram *')" class="text-white" />
                <x-text-input id="socials" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="socials" :value="old('socials')" required />
                <x-input-error :messages="$errors->get('socials')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="to_learn" :value="__('O que eu quero aprender?')" class="text-white" />
            <textarea id="to_learn" name="to_learn" class="block mt-1 w-full border-gray-300 bg-gray-900 border-gray-700 text-white rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500" rows="2">{{ old('to_learn') }}</textarea>
            <x-input-error :messages="$errors->get('to_learn')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="to_teach" :value="__('O que eu posso ensinar?')" class="text-white" />
            <textarea id="to_teach" name="to_teach" class="block mt-1 w-full border-gray-300 bg-gray-900 border-gray-700 text-white rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500" rows="2">{{ old('to_teach') }}</textarea>
            <x-input-error :messages="$errors->get('to_teach')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="c_password" :value="__('Senha *')" class="text-white" />
            <x-text-input id="c_password" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="c_password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('c_password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="c_password_confirmation" :value="__('Confirme a senha *')" class="text-white" />
            <x-text-input id="c_password_confirmation" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="c_password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('c_password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4 gap-4">
            <a class="underline text-sm text-white hover:text-gray-300 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500" href="/fornecedor">
                {{ __('É fornecedor/prestador?') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Cadastrar') }}
            </x-primary-button>
        </div>
    </form>
</x-modal>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const phoneInput = document.getElementById('phone');
        const phoneMask = new Inputmask('(99) 99999-9999');
        phoneMask.mask(phoneInput);

        const cpfInput = document.getElementById('cpf');
        const cpfMask = new Inputmask('999.999.999-99');
        cpfMask.mask(cpfInput);
    });

    document.addEventListener('alpine:init', () => {
        Alpine.data('cpfValidation', () => ({
            cpfError: '',
            validateCPF() {
                const input = this.$refs.cpfInput;
                const isValid = isValidCPF(input.value);
                if (!isValid) {
                    this.cpfError = 'CPF inválido';
                } else {
                    this.cpfError = '';
                }
            }
        }));
    });

    function isValidCPF(cpf) {
        cpf = cpf.replace(/[^\d]+/g, '');
        if (cpf.length === 0) return true;

        if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

        let soma = 0;
        for (let i = 0; i < 9; i++) {
            soma += parseInt(cpf.charAt(i)) * (10 - i);
        }
        let resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(cpf.charAt(9))) return false;

        soma = 0;
        for (let i = 0; i < 10; i++) {
            soma += parseInt(cpf.charAt(i)) * (11 - i);
        }
        resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;

        return resto === parseInt(cpf.charAt(10));
    }
</script>