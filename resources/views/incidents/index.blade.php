@extends('layouts.dashboard')

@section('title', 'Tableau de bord - IncidentDesk')
@section('heading', 'Tableau de bord des incidents')
@section('subheading', 'Vue d’ensemble, filtres rapides et suivi de vos déclarations.')

@section('header-actions')
    <a href="{{ route('incidents.create') }}"
        class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
        Nouvel incident
    </a>
@endsection

@section('content')
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <p class="text-xs font-medium text-slate-500">Total déclarés</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
        </div>

        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <p class="text-xs font-medium text-slate-500">Ouverts</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['open'] }}</p>
        </div>

        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <p class="text-xs font-medium text-slate-500">En cours</p>
            <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['in_progress'] }}</p>
        </div>

        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <p class="text-xs font-medium text-slate-500">Résolus / Clôturés</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['resolved'] }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form action="{{ route('incidents.index') }}" method="GET" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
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

            <div class="sm:col-span-2 flex items-end gap-2">
                <button type="submit"
                    class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">
                    Filtrer
                </button>
                <a href="{{ route('incidents.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>

        @if ($incidents->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Aucun incident trouvé pour ces critères.</p>
        @else
            <div class="divide-y divide-slate-200 border-t border-slate-200">
                @foreach ($incidents as $incident)
                    <div class="py-4 flex items-center justify-between gap-4">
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
                        <div class="flex items-center gap-3 shrink-0">
                            <a href="{{ route('incidents.edit', $incident) }}"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                Modifier
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
