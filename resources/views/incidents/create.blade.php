@extends('layouts.dashboard')

@section('title', 'Déclarer un incident - IncidentDesk')
@section('heading', 'Déclarer un incident')
@section('subheading', 'Renseignez les informations clés pour lancer le suivi.')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form action="{{ route('incidents.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="titre" class="block text-sm font-medium text-slate-700">Titre</label>
                <input id="titre" name="titre" type="text" value="{{ old('titre') }}" required autofocus
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div>
                <label for="priorite" class="block text-sm font-medium text-slate-700">Priorité</label>
                <select id="priorite" name="priorite" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    @foreach (['low' => 'Basse', 'medium' => 'Moyenne', 'high' => 'Haute', 'critical' => 'Critique'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('priorite', 'medium') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ route('incidents.index') }}" class="text-sm text-slate-600 hover:text-slate-800">
                    Retour au tableau de bord
                </a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                    Enregistrer l'incident
                </button>
            </div>
        </form>
    </div>
@endsection
