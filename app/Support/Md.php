<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/** Безпечний Markdown: HTML з адмінки вирізається, небезпечні посилання блокуються. */
class Md
{
    public static function render(?string $text): HtmlString
    {
        return new HtmlString(Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]));
    }
}
