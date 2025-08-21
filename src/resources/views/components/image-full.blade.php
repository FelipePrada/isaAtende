<div
    x-show="$store.imageModal.show"
    @click="$store.imageModal.close()"
    @click.stop
    x-transition
    class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50">
    <img 
        :src="$store.imageModal.url" 
        class="max-w-full max-h-full rounded shadow-lg"
    >
</div>
