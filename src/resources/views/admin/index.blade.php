<x-app-layout>
    <div class="w-full mx-auto p-6 mt-8 text-white min-h-screen">
        <h1 class="text-3xl font-bold mb-8 text-center">Painel Administrativo</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-neutral-800 p-6 rounded-xl shadow hover:shadow-lg transition"
                x-data="linkGenerator('{{ route('admin.generateSupplierLink') }}', '{{ csrf_token() }}')">

                <h2 class="text-xl font-semibold mb-4">Gerar link de fornecedor/prestador</h2>
                <p class="text-gray-300 mb-6">Crie rapidamente um link exclusivo para novos fornecedores/prestadores se cadastrarem.</p>

                <div class="flex gap-4 justify-center">
                    <x-primary-button
                        x-bind:disabled="loading"
                        @click="generateLink('fornecedor')">
                        <span>Gerar link fornecedor</span>
                    </x-primary-button>

                    <x-primary-button
                        x-bind:disabled="loading"
                        @click="generateLink('prestador')">
                        <span>Gerar link prestador</span>
                    </x-primary-button>
                </div>
            </div>

            <div class="bg-neutral-800 p-6 rounded-xl shadow hover:shadow-lg transition">

                <h2 class="text-xl font-semibold mb-4">Listagem de Usuários</h2>
                <p class="text-gray-300 mb-6">Acesse a lista de usuários cadastrados no nosso sistema.</p><br/>

                <div class="flex gap-4 justify-center">
                    <a href="{{ route('admin.listUsers') }}" @mouseup.stop>
                        <x-primary-button>
                            <span>Acessar lista de usuários</span>
                        </x-primary-button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function linkGenerator(url, csrfToken) {
            return {
                loading: false,
                generateLink(type) {
                    this.loading = true;
                    fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                type: type
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            navigator.clipboard.writeText(data.link).then(() => {
                                window.dispatchEvent(new CustomEvent('notify', {
                                    detail: {
                                        message: 'Link copiado para a área de transferência!',
                                        type: 'success'
                                    }
                                }));
                            });
                        })
                        .catch(() => {
                            window.dispatchEvent(new CustomEvent('notify', {
                                    detail: {
                                        message: 'Erro ao gerar link!',
                                        type: 'error'
                                    }
                                }));
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                }
            }
        }
    </script>

</x-app-layout>