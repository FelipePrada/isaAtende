<?php

namespace App\Helpers;

class TextHelper {
    public static function linkify($text) {
        $escaped = e($text);
        $pattern = '/(https?:\/\/[^\s<]+)/i';
        $replacement = '<a @click="openConfirmModal = true; window.dispatchEvent(new CustomEvent(\'confirm-link\', { detail: { link: \'$1\' } }))" target="_blank" rel="noopener noreferrer" class="text-blue-400 underline hover:text-blue-500 cursor-pointer" @mouseup.stop>$1</a>';
        return preg_replace($pattern, $replacement, $escaped);
    }
}
