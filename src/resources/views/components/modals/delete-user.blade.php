@props(['open' => false])

<x-modal name="openModalDeletar">
    <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
        @csrf
        @method('delete')

        <h2 class="text-lg font-medium text-gray-400">
            {{ __('Você tem certeza que deseja excluir sua conta?') }}
        </h2>

        <p class="mt-1 text-sm text-gray-100">
            {{ __('Uma vez que sua conta for excluída, todos os seus recursos e dados serão permanentemente apagados. Por favor, insira sua senha para confirmar que deseja excluir sua conta permanentemente.') }}
        </p>

        <div class="mt-6">
            <x-input-label for="password" value="{{ __('Senha') }}" class="sr-only" />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                placeholder="{{ __('Senha') }}" />

            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <div class="mt-6 flex justify-end">
            <x-danger-button class="ms-3">
                {{ __('Excluir Conta') }}
            </x-danger-button>
        </div>
    </form>
</x-modal>
