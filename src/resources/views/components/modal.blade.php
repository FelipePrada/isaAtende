@props(['width' => '96', 'maxWidth' => '96', 'zIndex' => '100', 'show' => false, 'name'])

<div
    x-data
    @click.self="
        event.stopPropagation();
        event.preventDefault();
        {{ $name }} = false;
        window.dispatchEvent(new CustomEvent('modal-closed', { detail: '{{ $name }}' }));
    "
    x-show="{{ $name }}"
    x-cloak
    class="fixed inset-0 bg-black bg-opacity-70 flex justify-center items-center backdrop-blur-sm p-5"
    style="display: none; z-index: {{ $zIndex }};">
    
    <div
        x-ref="modalContent"
        @mousedown.stop
        @mouseup.stop
        class="relative bg-white rounded-lg w-{{ $width }} max-w-{{ $maxWidth }} max-h-full overflow-y-auto scroll-touch {{ $name == 'openPostModal' ? '' : 'p-6' }} custom-scroll">
        
        <button
            @click="event.stopPropagation(); event.preventDefault(); {{ $name }} = false; window.dispatchEvent(new CustomEvent('modal-closed', { detail: '{{ $name }}' }))"
            class="absolute top-4 right-4 text-red-400 hover:text-terracota-500 text-2xl font-bold z-50">
            &times;
        </button>

        {{ $slot }}
    </div>
</div>
