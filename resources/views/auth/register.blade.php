@extends('layouts.app')

@section('title', 'Inscription - IncidentDesk')
@section('heading', 'Créer un compte')
@section('subheading', 'Rejoignez IncidentDesk pour déclarer et suivre vos incidents.')

@section('content')
    <form id="register-form" action="/register" method="POST" novalidate class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Nom complet</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autofocus
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            <p id="name-error" class="mt-1 hidden text-xs font-medium text-red-600"></p>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                placeholder="nom@domaine.com"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            <p id="email-error" class="mt-1 hidden text-xs font-medium text-red-600"></p>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe</label>
            <input id="password" name="password" type="password"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">

            {{-- Checker dynamique de robustesse --}}
            <div id="password-strength" class="mt-2.5 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Robustesse du mot de passe :</span>
                    <span id="strength-label" class="font-semibold text-slate-400">Non saisi</span>
                </div>

                <div class="grid grid-cols-3 gap-1.5 h-1.5">
                    <div id="bar-1" class="rounded-full bg-slate-200 transition-colors duration-200"></div>
                    <div id="bar-2" class="rounded-full bg-slate-200 transition-colors duration-200"></div>
                    <div id="bar-3" class="rounded-full bg-slate-200 transition-colors duration-200"></div>
                </div>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-slate-500 pt-1">
                    <li id="rule-length" class="flex items-center gap-1.5">
                        <span class="rule-dot inline-block h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                        8 caractères minimum
                    </li>
                    <li id="rule-case" class="flex items-center gap-1.5">
                        <span class="rule-dot inline-block h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                        Majuscule &amp; minuscule
                    </li>
                    <li id="rule-number" class="flex items-center gap-1.5">
                        <span class="rule-dot inline-block h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                        Au moins 1 chiffre
                    </li>
                    <li id="rule-symbol" class="flex items-center gap-1.5">
                        <span class="rule-dot inline-block h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                        Au moins 1 caractère spécial
                    </li>
                </ul>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            <p id="password-confirm-error" class="mt-1 hidden text-xs font-medium text-red-600"></p>
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
            Créer mon compte
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Déjà inscrit ?
        <a href="/login" class="font-semibold text-indigo-600 hover:text-indigo-500">Se connecter</a>
    </p>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('register-form');
            if (!form) return;

            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');

            const nameError = document.getElementById('name-error');
            const emailError = document.getElementById('email-error');
            const confirmError = document.getElementById('password-confirm-error');

            const strengthLabel = document.getElementById('strength-label');
            const bar1 = document.getElementById('bar-1');
            const bar2 = document.getElementById('bar-2');
            const bar3 = document.getElementById('bar-3');

            const rules = {
                length: document.getElementById('rule-length'),
                mixedCase: document.getElementById('rule-case'),
                number: document.getElementById('rule-number'),
                symbol: document.getElementById('rule-symbol'),
            };

            const emailRegex = /^[^@\s]+@[^@\s.]+\.[^@\s.]{2,}$/;

            function setFieldError(input, errorEl, message) {
                if (!errorEl) return;
                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    input.classList.remove('border-slate-300', 'focus:border-indigo-500');
                    input.classList.add('border-red-400', 'focus:border-red-500');
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    input.classList.remove('border-red-400', 'focus:border-red-500');
                    input.classList.add('border-slate-300', 'focus:border-indigo-500');
                }
            }

            function validateName(force = false) {
                const val = nameInput.value.trim();
                if (!val) {
                    if (force) setFieldError(nameInput, nameError, 'Veuillez saisir votre nom complet.');
                    return false;
                }
                setFieldError(nameInput, nameError, '');
                return true;
            }

            function validateEmail(force = false) {
                const val = emailInput.value.trim();
                if (!val) {
                    if (force) {
                        setFieldError(emailInput, emailError, 'Veuillez saisir une adresse e-mail.');
                    } else {
                        setFieldError(emailInput, emailError, '');
                    }
                    return false;
                }

                if (!emailRegex.test(val)) {
                    setFieldError(
                        emailInput,
                        emailError,
                        'Adresse incomplète : saisissez un format complet avec extension (ex. nom@domaine.com).'
                    );
                    return false;
                }

                setFieldError(emailInput, emailError, '');
                return true;
            }

            function toggleRuleItem(el, passed) {
                if (!el) return;
                const dot = el.querySelector('.rule-dot');
                if (passed) {
                    el.classList.remove('text-slate-500');
                    el.classList.add('text-emerald-700', 'font-medium');
                    if (dot) {
                        dot.classList.remove('bg-slate-300', 'bg-amber-400', 'bg-red-400');
                        dot.classList.add('bg-emerald-500');
                    }
                } else {
                    el.classList.remove('text-emerald-700', 'font-medium');
                    el.classList.add('text-slate-500');
                    if (dot) {
                        dot.classList.remove('bg-emerald-500');
                        dot.classList.add('bg-slate-300');
                    }
                }
            }

            function evaluatePassword() {
                const val = passwordInput.value;
                const checks = {
                    length: val.length >= 8,
                    mixedCase: /[a-z]/.test(val) && /[A-Z]/.test(val),
                    number: /[0-9]/.test(val),
                    symbol: /[^A-Za-z0-9]/.test(val),
                };

                toggleRuleItem(rules.length, checks.length);
                toggleRuleItem(rules.mixedCase, checks.mixedCase);
                toggleRuleItem(rules.number, checks.number);
                toggleRuleItem(rules.symbol, checks.symbol);

                const score = Object.values(checks).filter(Boolean).length;

                // Reset bars
                [bar1, bar2, bar3].forEach((b) => {
                    b.className = 'rounded-full bg-slate-200 transition-colors duration-200';
                });

                if (val.length === 0) {
                    strengthLabel.textContent = 'Non saisi';
                    strengthLabel.className = 'font-semibold text-slate-400';
                    return false;
                }

                if (score <= 2) {
                    strengthLabel.textContent = 'Faible';
                    strengthLabel.className = 'font-semibold text-red-600';
                    bar1.classList.add('bg-red-500');
                    return false;
                }

                if (score === 3) {
                    strengthLabel.textContent = 'Moyen';
                    strengthLabel.className = 'font-semibold text-amber-600';
                    bar1.classList.add('bg-amber-400');
                    bar2.classList.add('bg-amber-400');
                    return false;
                }

                // score === 4 (8+ chars, maj/min, chiffre, symbole)
                strengthLabel.textContent = 'Fort';
                strengthLabel.className = 'font-semibold text-emerald-600';
                bar1.classList.add('bg-emerald-500');
                bar2.classList.add('bg-emerald-500');
                bar3.classList.add('bg-emerald-500');
                return true;
            }

            function validateConfirm(force = false) {
                const pwd = passwordInput.value;
                const conf = confirmInput.value;
                if (!conf) {
                    if (force && pwd.length > 0) {
                        setFieldError(confirmInput, confirmError, 'Veuillez confirmer votre mot de passe.');
                    } else {
                        setFieldError(confirmInput, confirmError, '');
                    }
                    return false;
                }

                if (pwd !== conf) {
                    setFieldError(confirmInput, confirmError, 'La confirmation ne correspond pas au mot de passe.');
                    return false;
                }

                setFieldError(confirmInput, confirmError, '');
                return true;
            }

            nameInput.addEventListener('input', () => validateName(false));
            nameInput.addEventListener('blur', () => validateName(true));

            emailInput.addEventListener('input', () => validateEmail(false));
            emailInput.addEventListener('blur', () => validateEmail(true));

            passwordInput.addEventListener('input', () => {
                evaluatePassword();
                if (confirmInput.value.length > 0) {
                    validateConfirm(false);
                }
            });

            confirmInput.addEventListener('input', () => validateConfirm(false));
            confirmInput.addEventListener('blur', () => validateConfirm(true));

            form.addEventListener('submit', function (event) {
                const okName = validateName(true);
                const okEmail = validateEmail(true);
                const okPass = evaluatePassword();
                const okConf = validateConfirm(true);

                if (!okName || !okEmail || !okPass || !okConf) {
                    event.preventDefault();
                }
            });

            // Initialise l'état si une valeur est déjà présente (ex. retour après erreur serveur)
            evaluatePassword();
            if (emailInput.value.trim().length > 0) {
                validateEmail(false);
            }
        });
    </script>
@endsection
