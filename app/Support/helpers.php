<?php

declare(strict_types=1);

use Tiptap\Editor;

if (! function_exists('tiptap_converter')) {
    /**
     * Backward-compatible helper used across the app to convert TipTap JSON/HTML to HTML.
     */
    function tiptap_converter(): object
    {
        return new class
        {
            public function asHTML(mixed $content): string
            {
                if ($content === null || $content === '') {
                    return '';
                }

                try {
                    return (new Editor)->setContent($content)->getHTML();
                } catch (Throwable) {
                    return (string) $content;
                }
            }
        };
    }
}
