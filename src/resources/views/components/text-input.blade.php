@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} 
    {!! $attributes->merge([
        'class' => 'border-white/20 focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm bg-transparent text-white placeholder-gray-400 custom-datepicker-icon'
    ]) !!}>
