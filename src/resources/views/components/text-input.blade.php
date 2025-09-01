@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} 
    {!! $attributes->merge([
        'class' => 'border-black/10 focus:border-terracota-500 focus:ring-terracota-500 rounded-md shadow-sm bg-white text-gray-500 placeholder-gray-400 custom-datepicker-icon'
    ]) !!}>
