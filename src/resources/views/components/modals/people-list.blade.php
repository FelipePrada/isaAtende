<x-modal name="openPeopleModal" id="openPeopleModal" :width="'full'" :maxWidth="'xl'">
    <div x-data="peopleData({{ auth()->id() }})" x-init="init()" @click.outside="closeModal()" class="text-white p-6 overflow-y-auto max-h-[80vh] scroll-touch w-full custom-scroll">
        <h2 class="text-2xl font-bold mb-4 text-white text-center" x-text="title"></h2>
        <template x-if="people.length === 0">
            <p class="text-center text-gray-400">Nenhuma pessoa encontrada.</p>
        </template>
        <template x-for="person in people" :key="person.id">
            <div class="flex items-center gap-3 mb-2">
                <a :href="person.slug" @mouseup.stop>
                    <img :src="person.image_url"
                        alt=""
                        class="w-10 h-10 rounded-full object-cover border border-gray-600 min-w-[40px] min-h-[40px]" />
                </a>

                <div class="flex items-center justify-between w-full flex-nowrap">
                    <a :href="person.slug" @mouseup.stop>
                        <p class="text-white font-semibold" x-text="person.name"></p>
                    </a>

                    <template x-if="person.id !== loggedInUserId">
                        <div x-data="followComponent(person.id, person.is_following)" class="ml-auto">
                            <template x-if="following">
                                <button @mouseup.stop="unfollow"
                                    class="text-xs border border-white text-white rounded-full px-2 py-0.5 hover:bg-white/10 transition whitespace-nowrap shrink-0">
                                    - Seguindo
                                </button>
                            </template>
                            <template x-if="!following">
                                <button @mouseup.stop="follow"
                                    class="text-xs border border-white text-white rounded-full px-2 py-0.5 hover:bg-white/10 transition whitespace-nowrap shrink-0">
                                    + Seguir
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </template>


    </div>
</x-modal>

<script>
    function peopleData(loggedInUserId) {
        return {
            title: '',
            people: [],
            loggedInUserId: loggedInUserId,
            openPeople({
                type,
                postId = null,
                userId = null
            }) {
                this.title = type === 'likes' ? 'Curtidas' : type === 'followers' ? 'Seguidores' : 'Seguindo';

                let url = '';

                if (type === 'likes') {
                    url = `/posts/${postId}/likes`;
                } else if (type === 'followers') {
                    url = `/users/${userId}/followers`;
                } else if (type === 'following') {
                    url = `/users/${userId}/following`;
                }

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        this.people = data;
                        this.openPeopleModal = true;
                    });
            },
            closeModal() {
                this.openPeopleModal = false;
                this.people = [];
            },
            init() {
                window.openPeople = (id) => this.openPeople(id);
            }
        }
    }
</script>