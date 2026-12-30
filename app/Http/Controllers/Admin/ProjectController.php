<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\RichText;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Project::orderBy('position')->get()->makeVisible('published'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $project = Project::create($data + ['position' => (int) Project::max('position') + 1]);

        return response()->json($project->makeVisible('published'), 201);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $previous = $this->uploads($project);
        $project->update($this->validated($request, $project));
        $this->deleteUnused($previous);

        return response()->json($project->makeVisible('published'));
    }

    public function destroy(Project $project): JsonResponse
    {
        $previous = $this->uploads($project);
        $project->delete();
        $this->deleteUnused($previous);

        return response()->json(['deleted' => true]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $slugs = $request->validate([
            'slugs' => ['required', 'array'],
            'slugs.*' => ['required', 'string', 'distinct'],
        ])['slugs'];

        DB::transaction(function () use ($slugs) {
            $projects = Project::lockForUpdate()->get()->keyBy('slug');

            if ($projects->keys()->sort()->values()->all() !== collect($slugs)->sort()->values()->all()) {
                throw ValidationException::withMessages(['slugs' => 'La lista de proyectos ha cambiado. Recarga la página.']);
            }

            // La posición es única: primero se apartan todas para que no choquen entre sí.
            $offset = (int) $projects->max('position') + count($slugs);
            foreach ([$offset, 0] as $base) {
                foreach ($slugs as $i => $slug) {
                    $projects[$slug]->update(['position' => $base + $i + 1]);
                }
            }
        });

        return $this->index();
    }

    public function image(Request $request): JsonResponse
    {
        // El nombre y la extensión se generan a partir del contenido, no del archivo recibido.
        $request->validate(['image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120']], [
            'image.*' => 'La captura debe ser JPG, PNG o WebP y pesar como mucho 5 MB.',
        ]);

        return response()->json(['src' => '/uploads/'.$request->file('image')->store('', 'uploads')], 201);
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::unique('projects')->ignore($project)],
            'category' => ['required', 'string', 'max:255'],
            'illustration' => ['required', Rule::in(['dashboard', 'website', 'components'])],
            'published' => ['required', 'boolean'],
            'summary' => ['required', 'string', 'max:5000'],
            'problem' => ['required', 'string', 'max:5000'],
            'role' => ['required', 'string', 'max:5000'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'url_note' => ['nullable', 'string', 'max:255'],
            'technologies' => ['present', 'array', 'max:50'],
            'technologies.*' => ['required', 'string', 'max:100'],
            // Cada apartado es [título, texto] o [título, texto, [[nombre, detalle], …]].
            'sections' => ['present', 'array', 'max:50'],
            'sections.*' => ['required', 'array'],
            'sections.*.0' => ['required', 'string', 'max:255'],
            'sections.*.1' => ['required', 'string', 'max:10000'],
            'sections.*.2' => ['nullable', 'array', 'max:50'],
            'sections.*.2.*.0' => ['required', 'string', 'max:255'],
            'sections.*.2.*.1' => ['required', 'string', 'max:5000'],
            'screenshots' => ['present', 'array', 'max:30'],
            'screenshots.*.name' => ['required', 'string', 'max:100'],
            'screenshots.*.src' => ['required', 'string', 'max:255', 'regex:#^/(images|uploads)/[\w/-]+\.(jpe?g|png|webp)$#i'],
            'screenshots.*.alt' => ['required', 'string', 'max:255'],
            'screenshots.*.note' => ['nullable', 'string', 'max:255'],
        ], [
            'required' => 'Falta rellenar: :attribute.',
            'max' => 'Demasiado largo: :attribute.',
            'slug.regex' => 'La dirección solo admite minúsculas, números y guiones.',
            'slug.unique' => 'Ya hay un proyecto con esa dirección.',
            'url.url' => 'El enlace debe empezar por http:// o https://.',
        ], [
            'title' => 'título', 'slug' => 'dirección', 'category' => 'categoría', 'summary' => 'resumen',
            'problem' => 'problema que resuelve', 'role' => 'mi participación', 'url' => 'enlace', 'url_note' => 'nota del enlace',
            'technologies.*' => 'tecnología', 'sections.*.0' => 'título del apartado', 'sections.*.1' => 'texto del apartado',
            'sections.*.2.*.0' => 'nombre del punto', 'sections.*.2.*.1' => 'detalle del punto',
            'screenshots.*.name' => 'nombre de la captura', 'screenshots.*.src' => 'imagen de la captura',
            'screenshots.*.alt' => 'descripción de la captura', 'screenshots.*.note' => 'nota de la captura',
        ]);

        foreach (['summary', 'problem', 'role'] as $field) {
            $data[$field] = RichText::clean($data[$field]);
        }
        $data['sections'] = array_map(function (array $section) {
            $clean = [$section[0], RichText::clean($section[1])];
            if (! empty($section[2])) {
                $clean[] = array_map(fn (array $item) => [$item[0], RichText::clean($item[1])], $section[2]);
            }

            return $clean;
        }, $data['sections']);
        $data['screenshots'] = array_map(fn (array $screenshot) => array_filter($screenshot), $data['screenshots']);

        return $data;
    }

    /** Imágenes del proyecto subidas desde el panel; las de public/images son del repositorio y no se tocan. */
    private function uploads(Project $project): array
    {
        return collect($project->screenshots)->pluck('src')
            ->filter(fn (string $src) => str_starts_with($src, '/uploads/'))->all();
    }

    /** Borra del servidor las imágenes que ya no usa ningún proyecto. */
    private function deleteUnused(array $candidates): void
    {
        $used = Project::pluck('screenshots')->flatten(1)->pluck('src')->all();

        foreach (array_diff($candidates, $used) as $src) {
            Storage::disk('uploads')->delete(basename($src));
        }
    }
}
