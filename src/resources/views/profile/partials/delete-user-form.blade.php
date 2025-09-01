<section class="space-y-6" x-data="{ openModalDeletar: false }">
    <header>
        <h2 class="text-lg font-medium text-red-800">
            {{ __('Deletar Conta') }}
        </h2>

        <p class="mt-1 text-sm text-terracota-600">
            {{ __('Uma vez que sua conta for excluída, todos os seus recursos e dados serão permanentemente apagados. Por favor, insira sua senha para confirmar que deseja excluir sua conta permanentemente.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="openModalDeletar = true;"
    >{{ __('Deletar Conta') }}</x-danger-button>

    <x-modals.delete-user @close-modal="openModalDeletar = false"></x-modals.delete-user>
</section>
