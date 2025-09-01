@props(['open' => false])

<x-modal name="openFormRepostModal" :width="'full'" :maxWidth="'3xl'" :zIndex="'101'">
    <div x-data="repostForm()" x-init="init()" class="text-white lg:min-w-3xl" @click.stop>
        <h2 class="text-2xl font-bold mb-4 text-center" x-text="form.type === 'event' ? 'Compartilhar Evento' : 'Compartilhar Post'"></h2>

        <form 
            :action="form.type === 'post' ? `/posts/${form.id}/repost` : `/eventos/${form.id}/repost`" 
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            <input type="hidden" name="post_id" x-model="form.id" x-show="form.type === 'post'">
            <input type="hidden" name="event_id" x-model="form.id" x-show="form.type === 'event'">
            <div class="mb-4">
                <x-input-label for="content" :value="__('Conteúdo')" class="text-white" />
                <textarea 
                    id="content"
                    name="content"
                    class="block mt-1 w-full border-gray-300 bg-gray-900 border-gray-700 text-white rounded-md shadow-sm focus:border-terracota-500 focus:ring-terracota-500"
                    rows="3"
                >{{ old('content') }}</textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button class="ml-4">
                    <span x-text="'Compartilhar'"></span>
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>

<script>
    function repostForm() {
        return {
            form: {
                id: null,
                content: '',
                type: '',
            },
            init() {
                window.addEventListener('repost', (e) => {
                    const data = e.detail;
                    this.form.id = data.id;
                    this.form.type = data.type;
                    this.form.content = '';
                    window.dispatchEvent(new CustomEvent('openFormRepostModal'));
                });
            }
        };
    }
</script>