@props(['open' => false])

<x-modal name="openConfirmModal">
    <div x-data="confirmLink()" x-init="init()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" @click="openConfirmModal = false; event.stopPropagation(); event.preventDefault();">
        <div class="bg-gray-900 rounded-lg max-w-md w-full overflow-hidden text-white" @click.stop>
            <div class="text-center p-6">
                <h2 class="text-2xl font-bold text-green-500 mb-4">🚨 Confirmação</h2>
                <p class="text-gray-100 mb-6">
                    Você está prestes a ser redirecionado para um link de terceiros. Deseja continuar?
                </p>

                <div class="flex justify-center gap-4">
                    <button @click="openConfirmModal = false" 
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                        Cancelar
                    </button>
                    <a :href="link"
                        @click="openConfirmModal = false"
                        rel="noopener noreferrer"
                        target="_blank"
                        class="inline-flex items-center justify-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-md transition">
                        <i class="fa fa-link mr-2"></i> Abrir Link
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-modal>

<script>
    function confirmLink() {
        return {
            link: '#',

            init() {
                window.addEventListener('confirm-link', (e) => {
                    this.link = e.detail.link || '#';
                    this.$dispatch('openConfirmModal');
                });
            },
        };
    }
</script>
