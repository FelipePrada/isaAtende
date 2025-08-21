@props(['open' => false])

<x-modal name="openModalWhats">
    <div class="text-center p-6">
        <h2 class="text-2xl font-bold text-green-500 mb-4">🎉 Bem-vindo(a)!</h2>
        <p class="text-white mb-6">
            Participe agora do nosso grupo exclusivo no WhatsApp para não perder nenhuma novidade!
        </p>

        <a href="https://chat.whatsapp.com/Cijf6ivTX5MHFsSljq3maV" 
           target="_blank" 
           class="inline-flex items-center justify-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-md transition">
            <i class="fab fa-whatsapp mr-2"></i> Entrar no Grupo
        </a>
    </div>
</x-modal>
