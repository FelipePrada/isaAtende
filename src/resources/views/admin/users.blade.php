<x-app-layout>
    <div
        x-data="usersList()"
        x-init="init()"
        class="w-full mx-auto p-6 mt-8 text-white min-h-screen max-w-7xl">
        <div class="bg-neutral-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-3xl font-bold mb-8 text-center">Listagem de Usuários</h1>

            <!-- <a href="{{ route('admin.users.report') }}" class="inline-block mb-4">
                <x-primary-button>
                    <i class="fas fa-download"></i> &ensp;
                    Tabela .docx
                </x-primary-button>
            </a> -->

            <!-- Campo de pesquisa -->
            <x-text-input
                type="text"
                placeholder="Pesquisar por nome, email, CPF..."
                x-model="searchTerm"
                @input.debounce.500ms="onSearchChange()"
                class="w-full p-2 mb-6 text-black rounded" />

            <!-- Tabela -->
            <template x-if="filteredUsers.length > 0">
                <table class="w-full text-left text-white mb-4">
                    <thead class="hidden md:table-header-group">
                        <tr>
                            <th class="p-2">ID</th>
                            <th class="p-2">Nome</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">Telefone</th>
                            <th class="p-2">CPF/CNPJ</th>
                            <th class="p-2">Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="user in filteredUsers" :key="user.id">
                            <tr class="border-t border-gray-700 block md:table-row mb-4 md:mb-0">
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">ID:</span>
                                    <span x-text="user.id"></span>
                                </td>
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">Nome:</span>
                                    <span x-text="user.name"></span>
                                </td>
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">Email:</span>
                                    <span x-text="user.email"></span>
                                </td>
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">Telefone:</span>
                                    <span x-text="user.phone ?? '-'"></span>
                                </td>
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">CPF/CNPJ:</span>
                                    <span x-text="user.cpf_cnpj ?? '-'"></span>
                                </td>
                                <td class="p-2 block md:table-cell">
                                    <span class="font-semibold md:hidden">Perfil:</span>
                                    <span x-text="user.profile ?? '-'"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </template>

            <template x-if="filteredUsers.length === 0">
                <p class="text-gray-400 text-center">Nenhum usuário encontrado.</p>
            </template>

            <div class="mt-4 text-gray-300">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-2">
                    <div class="whitespace-nowrap text-center md:text-left">
                        Total de usuários: <span class="font-semibold" x-text="totalUsers"></span>
                    </div>

                    <div class="flex justify-center md:justify-end gap-2 flex-wrap text-sm">
                        <button
                            class="px-2 py-1 rounded bg-gray-700 hover:bg-gray-600 disabled:opacity-50"
                            :disabled="currentPage === 1"
                            @click="goToPage(currentPage - 1)">
                            Anterior
                        </button>

                        <span class="px-2 py-1 rounded whitespace-nowrap"
                            x-text="`Página ${currentPage} de ${lastPage}`"></span>

                        <button
                            class="px-2 py-1 rounded bg-gray-700 hover:bg-gray-600 disabled:opacity-50"
                            :disabled="currentPage === lastPage"
                            @click="goToPage(currentPage + 1)">
                            Próximo
                        </button>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <script>
        function usersList() {
            return {
                users: [],
                searchTerm: '',
                currentPage: 1,
                lastPage: 1,
                totalUsers: 0,
                loading: false,

                init() {
                    this.fetchUsers();
                },

                fetchUsers(page = 1) {
                    this.loading = true;
                    const params = new URLSearchParams();
                    params.append('page', page);
                    if (this.searchTerm) {
                        params.append('search', this.searchTerm);
                    }
                    fetch(`{{ route('admin.apiUsers') }}?${params.toString()}`)
                        .then(res => res.json())
                        .then(data => {
                            this.users = data.users;
                            this.currentPage = data.current_page;
                            this.lastPage = data.last_page;
                            this.totalUsers = data.total;
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },

                get filteredUsers() {
                    return this.users;
                },

                goToPage(page) {
                    if (page < 1 || page > this.lastPage) return;
                    this.currentPage = page;
                    this.fetchUsers(page);
                },

                onSearchChange() {
                    this.currentPage = 1;
                    this.fetchUsers();
                }
            }
        }
    </script>

</x-app-layout>