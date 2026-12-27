<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Project::orderBy('position')->get());
    }

    public function show(Project $project): JsonResponse
    {
        $next = Project::where('position', '>', $project->position)->orderBy('position')->first()
            ?? Project::orderBy('position')->first();

        return response()->json([
            'project' => $project,
            'next' => $next->only(['slug', 'title']),
        ]);
    }

    public function contact(Request $request): JsonResponse
    {
        ContactMessage::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'message' => ['required', 'string', 'max:5000'],
        ]));

        return response()->json(['message' => 'Gracias por escribirme. Tu mensaje se ha guardado.'], 201);
    }
}
