<x-modal name="openCadastroModal">
    <h2 class="text-2xl font-bold mb-4 text-white text-center">Cadastro - Isa Atende</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Nome -->
        <div>
            <x-input-label for="name" :value="__('Nome *')" class="text-white" />
            <x-text-input id="name" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="c_email" :value="__('Email *')" class="text-white" />
            <x-text-input id="c_email" class="block mt-1 w-full bg-gray-900 border-gray-700" type="email" name="c_email" :value="old('c_email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('c_email')" class="mt-2" />
        </div>

        <!-- CPF + Data de nascimento -->
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div x-data="cpfValidation()">
                <x-input-label for="cpf" :value="__('CPF *')" class="text-white" />
                <x-text-input id="cpf" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="cpf" :value="old('cpf')" required autocomplete="username" x-ref="cpfInput" x-on:blur="validateCPF()" />
                <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                <template x-if="cpfError">
                    <span class="text-red-500 text-sm" x-text="cpfError"></span>
                </template>
            </div>
            <div x-data="birthdateValidation()">
                <x-input-label for="birthdate" :value="__('Data de nascimento *')" class="text-white" />
                <x-text-input id="birthdate" name="birthdate" type="text" class="block mt-1 w-full bg-gray-900 border-gray-700" placeholder="dd/mm/aaaa" x-model="value" x-on:input="applyMask" x-on:blur="validate" />
                <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
                <template x-if="error">
                    <span class="text-red-500 text-sm" x-text="error"></span>
                </template>
            </div>
        </div>

        <!-- Telefone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Telefone *')" class="text-white" />
            <x-text-input id="phone" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="phone" :value="old('phone')" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Seletor Pais/Cuidadores ou Escola -->
        <div class="mt-4">
            <x-input-label for="tipo" :value="__('Você é:')" class="text-white" />
            <select id="tipo" name="tipo" class="block mt-1 w-full bg-gray-900 border-gray-700 text-white rounded-md"
                    x-model="tipoSelecionado">
                <option value="">Selecione</option>
                <option value="pais">Pais / Cuidadores</option>
                <option value="escola">Escola</option>
            </select>
            <x-input-error :messages="$errors->get('tipo')" class="mt-2" />
        </div>

        <!-- Formulário específico para Pais/Cuidadores -->
        <div class="mt-6 space-y-6" x-show="">

            <!-- Pergunta 1 -->
            <div>
                <x-input-label :value="__('1. Qual a faixa etária do seu filho(a)?')" class="text-white mb-2" />
                <select name="faixa_etaria" class="block w-full bg-gray-900 border-gray-700 text-white rounded-md">
                    <option value="0">Não se aplica</option>    
                    <option value="1">0 a 11 meses</option>
                    <option value="2">1 ano a 1 ano e 6 meses</option>
                    <option value="3">1 ano e 7 meses a 1 ano e 11 meses</option>
                    <option value="4">2 anos a 2 anos e 5 meses</option>
                    <option value="5">2 anos e 6 meses a 2 anos e 11 meses</option>
                    <option value="6">3 anos a 3 anos e 5 meses</option>
                    <option value="7">3 anos e 6 meses a 3 anos e 11 meses</option>
                    <option value="8">4 anos a 4 anos e 5 meses</option>
                    <option value="9">4 anos e 6 meses a 4 anos e 11 meses</option>
                    <option value="10">5 anos a 5 anos e 5 meses</option>
                    <option value="11">5 anos e 6 meses a 5 anos e 11 meses</option>
                </select>
            </div>

            <!-- Pergunta 2 -->
            <div>
                <x-input-label :value="__('2. Quais formas de comunicação seu filho(a) utiliza com mais frequência?')" class="text-white mb-2" />
                <select name="comunicacao" class="block w-full bg-gray-900 border-gray-700 text-white rounded-md">
                    <option value="ambos">Ambos</option>
                    <option value="gestual">Gestual</option>
                    <option value="sons">Sons ou balbucios</option>
                    <option value="palavras">Palavras isoladas</option>
                    <option value="frases-curtas">Frases curtas (até 2-3 palavras)</option>
                    <option value="frases-longas">Frases maiores (4+ palavras)</option>
                </select>
            </div>

            <!-- Pergunta 3 -->
            <div>
                <x-input-label :value="__('3. Seu filho(a) já recebeu algum diagnóstico?')" class="text-white mb-2" />
                <select name="diagnostico" class="block w-full bg-gray-900 border-gray-700 text-white rounded-md">
                    <option value="atraso">Atraso de fala e linguagem / Desenvolvimento Global</option>
                    <option value="tdl">Transtorno do Desenvolvimento de Linguagem (TDL)</option>
                    <option value="tea">Transtorno do Espectro Autista (TEA)</option>
                    <option value="aprendizagem">Transtorno de Aprendizagem</option>
                    <option value="pc">Paralisia Cerebral</option>
                    <option value="deficiencia">Deficiência Intelectual</option>
                    <option value="sindrome">Síndromes genéticas</option>
                    <option value="nenhum">Nenhum diagnóstico</option>
                    <option value="avaliacao">Em processo de avaliação/investigação</option>
                    <option value="naoinformar">Prefiro não informar</option>
                </select>
            </div>

            <!-- Pergunta 4 -->
            <div>
                <x-input-label :value="__('4. O que você gostaria de receber de material para usar em casa?')" class="text-white mb-2" />
                <select name="material" class="block w-full bg-gray-900 border-gray-700 text-white rounded-md">
                    <option value="celular">Rotina do uso do celular e TV</option>
                    <option value="desfralde">Como desfraldar de forma gentil?</option>
                    <option value="chupeta">História da fadinha da chupeta</option>
                </select>
            </div>
        </div>

        <!-- Senha -->
        <div class="mt-4">
            <x-input-label for="c_password" :value="__('Senha *')" class="text-white" />
            <x-text-input id="c_password" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="c_password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('c_password')" class="mt-2" />
        </div>

        <!-- Confirmação de Senha -->
        <div class="mt-4">
            <x-input-label for="c_password_confirmation" :value="__('Confirme a senha *')" class="text-white" />
            <x-text-input id="c_password_confirmation" class="block mt-1 w-full bg-gray-900 border-gray-700"
                type="password" name="c_password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('c_password_confirmation')" class="mt-2" />
        </div>

        <!-- Botão -->
        <div class="flex items-center justify-end mt-4 gap-4">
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