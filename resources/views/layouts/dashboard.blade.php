<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IncidentDesk')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <nav class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('incidents.index') }}" class="flex items-center gap-2 font-bold text-slate-900">
                    <span class="inline-flex items-center rounded-md bg-indigo-600 px-2 py-1 text-xs font-semibold text-white">
                        ID
                    </span>
                    <span>IncidentDesk</span>
                </a>

                <a href="{{ route('incidents.index') }}"
                    class="text-sm font-medium {{ request()->routeIs('incidents.index') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">
                    Incidents
                </a>

                <a href="{{ route('incidents.create') }}"
                    class="text-sm font-medium {{ request()->routeIs('incidents.create') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">
                    Déclarer
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden sm:inline text-sm text-slate-600">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">@yield('heading')</h1>
                @hasSection('subheading')
                    <p class="mt-1 text-sm text-slate-600">@yield('subheading')</p>
                @endif
            </div>

            @yield('header-actions')
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
