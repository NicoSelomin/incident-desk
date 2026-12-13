@extends('layouts.app')

@section('title', 'Détail incident - IncidentDesk')
@section('heading', $incident->titre)
@section('subheading', 'Priorité : ' . $incident->priorite . ' · Statut : ' . $incident->statut)

@section('content')
    <div class="space-y-4 text-sm text-slate-700">
        <div>
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Description</h2>
            <p class="mt-1 whitespace-pre-line">{{ $incident->description }}</p>
        </div>

        @if ($incident->resolved_at)
            <p class="text-xs text-emerald-700">
                Résolu le {{ $incident->resolved_at->format('d/m/Y H:i') }}
            </p>
        @endif
    </div>

    <div class="mt-6 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('incidents.index') }}" class="text-sm text-slate-600 hover:text-slate-800">
            Retour à la liste
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('incidents.edit', $incident) }}"
                class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                Modifier
            </a>

            <form action="{{ route('incidents.destroy', $incident) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">
                    Supprimer
                </button>
            </form>
        </div>
    </div>
@endsection
