<x-modal name="openLoginModal">
    <h2 class="text-2xl font-bold mb-4 text-black text-center">Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <x-input-label for="email" :value="__('E-mail')" class="text-gray-600" />
            <x-text-input id="email" class="block mt-1 w-full bg-gray-900 border-gray-700" type="text" name="email" :value="old('email')" required autofocus autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mb-4">
            <x-input-label for="password" :value="__('Senha')" class="text-gray-600" />
            <x-text-input id="password" class="block mt-1 w-full bg-gray-900 border-gray-700" type="password" name="password" :value="old('password')" required autofocus autocomplete="password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-500 text-yellow-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Manter conectado</span>
            </label>
        </div>
        <div class="flex items-center justify-end mt-4 gap-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-300 hover:text-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500" href="{{ route('password.request') }}">
                {{ __('Esqueci minha senha') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Entrar') }}
            </x-primary-button>
        </div>
        <p class="text-sm text-gray-600 text-center mt-4">
            Não é cadastrado? <a class="underline cursor-pointer text-sm text-gray-600 hover:text-gray-300 hover:text-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500" @click="openLoginModal = false; openCadastroModal = true;">clique aqui para se cadastrar</a>
        </p>
    </form>
</x-modal>