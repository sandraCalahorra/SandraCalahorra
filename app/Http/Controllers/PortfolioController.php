<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Project::where('published', true)->orderBy('position')->get());
    }

    public function show(Project $project): JsonResponse
    {
        abort_unless($project->published, 404);

        $published = Project::where('published', true)->orderBy('position');
        $next = $published->clone()->where('position', '>', $project->position)->first() ?? $published->first();

        return response()->json([
            'project' => $project,
            'next' => $next->only(['slug', 'title']),
        ]);
    }

    public function contact(Request $request): JsonResponse
    {
        $contact = ContactMessage::create($request->validate([
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'email' => ['required', 'email', 'max:254'],
            'message' => ['required', 'string', 'max:5000'],
        ]));

        // El mensaje ya está guardado: si falla el correo, se registra el error y no se pierde nada.
        if ($recipient = config('mail.contact_to')) {
            try {
                Mail::to($recipient)->send(new ContactReceived($contact));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->json(['message' => 'Gracias por escribirme. He recibido tu mensaje.'], 201);
    }
}
