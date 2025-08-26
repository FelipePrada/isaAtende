@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} 
    {!! $attributes->merge([
        'class' => 'border-black/10 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm bg-transparent text-gray-500 placeholder-gray-400 custom-datepicker-icon'
    ]) !!}>
