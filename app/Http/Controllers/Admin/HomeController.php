<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\HomeContent;
use App\Support\RichText;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    /** Textos que se escriben con el editor. */
    private const RICH = ['hero.intro', 'about.lead', 'about.text', 'skills.description', 'projects.description', 'process.description', 'contact.text'];

    private const ICONS = ['window', 'server', 'palette', 'tools', 'code', 'edit', 'search', 'sync', 'mail', 'send'];

    public function show(): JsonResponse
    {
        return response()->json(HomeContent::get());
    }

    public function update(Request $request): JsonResponse
    {
        $line = ['required', 'string', 'max:255'];
        $text = ['required', 'string', 'max:5000'];
        $tags = ['present', 'array', 'max:50'];
        $tag = ['required', 'string', 'max:100'];

        $content = $request->validate([
            'hero.role' => $line,
            'hero.title' => $line,
            'hero.intro' => $text,
            'hero.areas' => $tags,
            'hero.areas.*' => $tag,
            'about.title' => $line,
            'about.lead' => $text,
            'about.text' => $text,
            'about.stats' => ['required', 'array', 'size:3'],
            'about.stats.*.value' => $line,
            'about.stats.*.title' => $line,
            'about.stats.*.copy' => $line,
            'about.principles' => ['required', 'array', 'size:3'],
            'about.principles.*.title' => $line,
            'about.principles.*.copy' => $text,
            'about.experience' => $tags,
            'about.experience.*' => $tag,
            'skills.title' => $line,
            'skills.description' => $text,
            'skills.items' => ['present', 'array', 'max:20'],
            'skills.items.*.title' => $line,
            'skills.items.*.copy' => $text,
            'skills.items.*.icon' => ['required', Rule::in(self::ICONS)],
            'skills.items.*.tags' => $tags,
            'skills.items.*.tags.*' => $tag,
            'projects.title' => $line,
            'projects.description' => $text,
            'projects.now' => ['nullable', 'string', 'max:255'],
            'projects.now_tags' => $tags,
            'projects.now_tags.*' => $tag,
            'process.title' => $line,
            'process.description' => $text,
            'process.phases' => ['required', 'array', 'size:4'],
            'process.phases.*.title' => $line,
            'process.phases.*.copy' => $text,
            'contact.title' => $line,
            'contact.text' => $text,
            'contact.email' => ['required', 'email', 'max:254'],
            'contact.github' => ['required', 'url:http,https', 'max:255'],
            'contact.cv' => ['required', 'string', 'max:255', 'regex:#^/(cv-sandra-calahorra|uploads/\w+)\.pdf$#'],
        ], [
            'required' => 'Hay un texto obligatorio vacío (:attribute).',
            'max' => 'Hay un texto demasiado largo (:attribute).',
            'contact.email.email' => 'El correo de contacto no es válido.',
            'contact.github.url' => 'El enlace de GitHub debe empezar por https://.',
        ]);

        foreach (self::RICH as $field) {
            data_set($content, $field, RichText::clean(data_get($content, $field)));
        }

        $previous = HomeContent::get()['contact']['cv'];
        HomeContent::save($content);

        if ($previous !== $content['contact']['cv'] && str_starts_with($previous, '/uploads/')) {
            Storage::disk('uploads')->delete(basename($previous));
        }

        return $this->show();
    }

    public function cv(Request $request): JsonResponse
    {
        $request->validate(['cv' => ['required', 'file', 'mimes:pdf', 'max:5120']], [
            'cv.*' => 'El CV debe ser un PDF de 5 MB como mucho.',
        ]);

        return response()->json(['src' => '/uploads/'.$request->file('cv')->store('', 'uploads')], 201);
    }
}
