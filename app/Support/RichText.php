<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/** Texto con formato del editor del panel. */
class RichText
{
    /**
     * Deja solo las etiquetas que ofrece el editor.
     * Lo que no empieza por un bloque es texto sin formato: la web (RichText.vue) lo muestra tal cual, sin interpretarlo.
     */
    public static function clean(string $text): string
    {
        if (! preg_match('/^<(p|ul|ol)>/', $text)) {
            return $text;
        }

        $config = (new HtmlSanitizerConfig)
            ->allowElement('p')->allowElement('br')->allowElement('strong')->allowElement('em')
            ->allowElement('ul')->allowElement('ol')->allowElement('li')
            ->allowElement('a', ['href'])
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->forceAttribute('a', 'target', '_blank')
            ->forceAttribute('a', 'rel', 'noopener noreferrer');

        return (new HtmlSanitizer($config))->sanitize($text);
    }
}
