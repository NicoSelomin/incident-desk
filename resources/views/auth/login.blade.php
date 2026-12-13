@extends('layouts.app')

@section('title', 'Connexion - IncidentDesk')
@section('heading', 'Connexion à votre espace')
@section('subheading', 'Accédez au suivi et à la résolution des incidents.')

@section('content')
    <form action="/login" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe</label>
            <input id="password" name="password" type="password" required
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input name="remember" type="checkbox" value="1"
                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Se souvenir de moi
            </label>
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
            Se connecter
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Pas encore de compte ?
        <a href="/register" class="font-semibold text-indigo-600 hover:text-indigo-500">Créer un compte</a>
    </p>
@endsection
