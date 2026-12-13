@extends('layouts.dashboard')

@section('title', 'Modifier incident - IncidentDesk')
@section('heading', 'Modifier l\'incident')
@section('subheading', 'Mise à jour de la qualification et du statut.')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form action="{{ route('incidents.update', $incident) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="titre" class="block text-sm font-medium text-slate-700">Titre</label>
                <input id="titre" name="titre" type="text" value="{{ old('titre', $incident->titre) }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div>
                <label for="priorite" class="block text-sm font-medium text-slate-700">Priorité</label>
                <select id="priorite" name="priorite" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    @foreach (['low' => 'Basse', 'medium' => 'Moyenne', 'high' => 'Haute', 'critical' => 'Critique'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('priorite', $incident->priorite) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="statut" class="block text-sm font-medium text-slate-700">Statut</label>
                <select id="statut" name="statut" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    @foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'resolved' => 'Résolu', 'closed' => 'Clôturé'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('statut', $incident->statut) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">{{ old('description', $incident->description) }}</textarea>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ route('incidents.show', $incident) }}" class="text-sm text-slate-600 hover:text-slate-800">
                    Annuler
                </a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
@endsection
