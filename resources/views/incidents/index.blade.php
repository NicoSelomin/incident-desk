@extends('layouts.app')

@section('title', 'Incidents - IncidentDesk')
@section('heading', 'Mes incidents')
@section('subheading', 'Suivi, filtrage et résolution de vos déclarations.')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('incidents.create') }}"
            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
            Nouvel incident
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Déconnexion
            </button>
        </form>
    </div>

    <form action="{{ route('incidents.index') }}" method="GET" class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div>
            <label for="statut" class="block text-xs font-medium text-slate-600">Statut</label>
            <select id="statut" name="statut"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Tous</option>
                @foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'resolved' => 'Résolu', 'closed' => 'Clôturé'] as $val => $label)
                    <option value="{{ $val }}" @selected($filters['statut'] === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="priorite" class="block text-xs font-medium text-slate-600">Priorité</label>
            <select id="priorite" name="priorite"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Toutes</option>
                @foreach (['low' => 'Basse', 'medium' => 'Moyenne', 'high' => 'Haute', 'critical' => 'Critique'] as $val => $label)
                    <option value="{{ $val }}" @selected($filters['priorite'] === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit"
                class="w-full rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">
                Filtrer
            </button>
            <a href="{{ route('incidents.index') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                Réinit.
            </a>
        </div>
    </form>

    @if ($incidents->isEmpty())
        <p class="text-sm text-slate-500 py-4">Aucun incident trouvé pour ces critères.</p>
    @else
        <div class="divide-y divide-slate-200 border-t border-slate-200">
            @foreach ($incidents as $incident)
                <div class="py-4 flex items-start justify-between gap-4">
                    <div>
                        <a href="{{ route('incidents.show', $incident) }}"
                            class="text-base font-semibold text-slate-900 hover:text-indigo-600">
                            {{ $incident->titre }}
                        </a>
                        <p class="mt-1 text-xs text-slate-500">
                            Priorité : <span class="font-medium text-slate-700">{{ $incident->priorite }}</span>
                            · Statut : <span class="font-medium text-slate-700">{{ $incident->statut }}</span>
                        </p>
                    </div>
                    <a href="{{ route('incidents.edit', $incident) }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-500 shrink-0">
                        Modifier
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
