<?php

namespace App\Support;

use App\Models\Setting;

/** Textos de la portada: los de resources/content/home.json, salvo lo que se haya guardado desde el panel. */
class HomeContent
{
    public static function get(): array
    {
        $content = json_decode(file_get_contents(resource_path('content/home.json')), true, flags: JSON_THROW_ON_ERROR);

        // Si la base de datos falla, la portada sale con los textos originales.
        $saved = rescue(fn () => Setting::find('home')?->value, []) ?? [];

        // Se combina campo a campo para que los que se añadan más adelante tengan su valor original.
        foreach ($content as $section => $fields) {
            $content[$section] = array_merge($fields, $saved[$section] ?? []);
        }

        return $content;
    }

    public static function save(array $content): void
    {
        Setting::updateOrCreate(['key' => 'home'], ['value' => $content]);
    }
}
