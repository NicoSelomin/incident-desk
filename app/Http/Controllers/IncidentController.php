<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    public function index(Request $request): View
    {
        $baseQuery = $request->user()->incidents();

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'open' => (clone $baseQuery)->where('statut', 'open')->count(),
            'in_progress' => (clone $baseQuery)->where('statut', 'in_progress')->count(),
            'resolved' => (clone $baseQuery)->whereIn('statut', ['resolved', 'closed'])->count(),
        ];

        $query = (clone $baseQuery)->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut'));
        }

        if ($request->filled('priorite')) {
            $query->where('priorite', $request->string('priorite'));
        }

        $incidents = $query->get();

        return view('incidents.index', [
            'incidents' => $incidents,
            'stats' => $stats,
            'filters' => [
                'statut' => $request->string('statut')->toString(),
                'priorite' => $request->string('priorite')->toString(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('incidents.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priorite' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
        ]);

        $request->user()->incidents()->create([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'priorite' => $validated['priorite'],
            'statut' => 'open',
            'resolved_at' => null,
        ]);

        return redirect()
            ->route('incidents.index')
            ->with('status', 'Incident déclaré avec succès.');
    }

    public function show(Incident $incident): View
    {
        Gate::authorize('view', $incident);

        return view('incidents.show', [
            'incident' => $incident,
        ]);
    }

    public function edit(Incident $incident): View
    {
        Gate::authorize('update', $incident);

        return view('incidents.edit', [
            'incident' => $incident,
        ]);
    }

    public function update(Request $request, Incident $incident): RedirectResponse
    {
        Gate::authorize('update', $incident);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priorite' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'statut' => ['required', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
        ]);

        $resolvedAt = $validated['statut'] === 'resolved'
            ? ($incident->resolved_at ?? now())
            : null;

        $incident->update([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'priorite' => $validated['priorite'],
            'statut' => $validated['statut'],
            'resolved_at' => $resolvedAt,
        ]);

        return redirect()
            ->route('incidents.show', $incident)
            ->with('status', 'Incident mis à jour.');
    }

    public function destroy(Incident $incident): RedirectResponse
    {
        Gate::authorize('delete', $incident);

        $incident->delete();

        return redirect()
            ->route('incidents.index')
            ->with('status', 'Incident supprimé.');
    }
}
