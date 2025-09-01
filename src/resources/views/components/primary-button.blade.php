@props(['disabled' => false])

<button
    {{ $attributes->except('class')->merge(['type' => 'submit']) }}
    @disabled($disabled)
    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-terracota-500
        bg-terracota-600 hover:bg-terracota-700 focus:bg-terracota-700 active:bg-terracota-900 text-white
        disabled:bg-gray-400 disabled:text-gray-200 disabled:cursor-not-allowed"
    x-bind:class="{
        'bg-terracota-600 hover:bg-terracota-700 focus:bg-terracota-700 active:bg-terracota-900 text-white': !$el.disabled,
        'bg-gray-400 text-gray-200 cursor-not-allowed': $el.disabled
    }"
>
    {{ $slot }}
</button>