@props(['content', 'maxLength' => 200])

@php
    use App\Helpers\TextHelper;

    $sanitizedContent = strip_tags(html_entity_decode($content));
    $isLong = strlen($sanitizedContent) > $maxLength;
    $shortContent = $isLong ? mb_substr($sanitizedContent, 0, $maxLength) . '...' : $sanitizedContent;
    $linkedShort = nl2br(TextHelper::linkify($shortContent));
    $linkedFull = nl2br(TextHelper::linkify($sanitizedContent));
@endphp

<div x-data="{ expanded: false }" class="text-white">
    <template x-if="!expanded">
        <p>{!! $linkedShort !!}</p>
    </template>

    <template x-if="expanded">
        <p>{!! $linkedFull !!}</p>
    </template>

    @if($isLong)
    <button 
        @mouseup.stop
        @click.stop="expanded = !expanded"
        class="text-blue-400 hover:underline mt-1">
        <span x-text="expanded ? 'Mostrar menos' : 'Ler mais'"></span>
    </button>
    @endif
</div>
