
<!DOCTYPE html>
<html lang="fr" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Paramètres</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Lexend', 'sans-serif'] },
                    colors: {
                        primary: '#2563eb',
                        darkblue: '#172554'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background: #f8fafc;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }
    </style>
</head>

<body class="text-slate-800">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-64 bg-white border-r border-slate-200 flex-col fixed inset-y-0">

        <div class="p-6 flex items-center gap-3 border-b border-slate-100">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white">
                <span class="material-symbols-outlined">school</span>
            </div>

            <div>
                <h1 class="font-bold text-xl text-slate-900">EduSecure</h1>
                <p class="text-xs text-slate-500">GradeScanner Pro</p>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <p class="text-xs font-semibold text-slate-400 uppercase px-3 mb-3">
                Menu principal
            </p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
                <span class="material-symbols-outlined">dashboard</span>
                Tableau de bord
            </a>

            <a href="{{ route('importation') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
                <span class="material-symbols-outlined">document_scanner</span>
                Scanner / Upload
            </a>

            <a href="{{ route('feuilles-notes') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
                <span class="material-symbols-outlined">description</span>
                Feuilles de notes
            </a>

            <a href="{{ route('archives') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50">
                <span class="material-symbols-outlined">archive</span>
                Archives
            </a>

            <a href="{{ route('parametres') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-50 text-blue-700 font-semibold">
                <span class="material-symbols-outlined">settings</span>
                Paramètres
            </a>

        </nav>

        <div class="p-4">

            <div class="bg-blue-50 rounded-xl p-4 mb-4">
                <div class="flex items-center gap-2 text-blue-700 mb-2">
                    <span class="material-symbols-outlined">cloud_done</span>
                    <span class="font-semibold text-sm">Storage Secure</span>
                </div>

                <p class="text-xs text-slate-500 mb-3">
                    Votre espace de stockage est sécurisé.
                </p>

                <div class="w-full bg-blue-100 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width:65%"></div>
                </div>

                <p class="text-xs text-slate-500 mt-2">65% utilisé</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl">
                    <span class="material-symbols-outlined">logout</span>
                    Déconnexion
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 lg:ml-64">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">

            <div>
                <h2 class="text-xl font-bold text-slate-900">Paramètres</h2>
                <p class="text-sm text-slate-500">
                    Gérez votre compte et les préférences de votre plateforme.
                </p>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('dashboard') }}"
                   class="p-2 rounded-full hover:bg-slate-100">
                    <span class="material-symbols-outlined">home</span>
                </a>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold">{{ $user->name ?? 'Utilisateur' }}</p>
                        <p class="text-xs text-slate-500">{{ $user->fonction ?? 'Administrateur' }}</p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                        {{ strtoupper(substr($user->name ?? 'US', 0, 2)) }}
                    </div>
                </div>

            </div>
        </header>

        <!-- PAGE -->
        <div class="p-6 lg:p-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900">
                    Paramètres du compte
                </h1>

                <p class="text-slate-500 mt-1">
                    Personnalisez votre expérience EduSecure et gérez vos informations.
                </p>
            </div>

            <!-- MESSAGES -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- INFORMATIONS PERSONNELLES -->
            <section class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">

                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined">person</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg">Informations personnelles</h3>
                        <p class="text-sm text-slate-500">
                            Gérez les informations de votre profil.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6 items-center mb-8">

                    <div class="w-20 h-20 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-2xl font-bold">
                        {{ strtoupper(substr($user->name ?? 'US', 0, 2)) }}
                    </div>

                    <div>
                        <h4 class="font-semibold text-slate-900">
                            {{ $user->name ?? 'Utilisateur' }}
                        </h4>
                        <p class="text-sm text-slate-500">
                            {{ $user->fonction ?? 'Administrateur' }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">
                            Compte EduSecure
                        </p>
                    </div>

                </div>

                <form action="{{ route('parametres.update') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium mb-2">Nom complet</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $user->name ?? '') }}"
                                   required
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Adresse e-mail</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $user->email ?? '') }}"
                                   required
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Téléphone</label>
                            <input type="tel"
                                   name="telephone"
                                   value="{{ old('telephone', $user->telephone ?? '') }}"
                                   placeholder="Exemple : 77 123 45 67"
                                   maxlength="20"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Fonction</label>
                            <input type="text"
                                   name="fonction"
                                   value="{{ old('fonction', $user->fonction ?? '') }}"
                                   placeholder="Exemple : Administrateur"
                                   maxlength="100"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-medium transition">
                            <span class="material-symbols-outlined align-middle text-sm mr-1">save</span>
                            Enregistrer les modifications
                        </button>
                    </div>

                </form>

            </section>

            <!-- SECURITE -->
            <section class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">

                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined">shield_lock</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg">Sécurité du compte</h3>
                        <p class="text-sm text-slate-500">
                            Protégez votre compte et vos données.
                        </p>
                    </div>
                </div>

                <!-- MOT DE PASSE -->
                <div class="border border-slate-100 rounded-xl p-5 mb-5">

                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-blue-600 text-2xl">lock</span>

                            <div>
                                <h4 class="font-semibold">Mot de passe</h4>
                                <p class="text-xs text-slate-500">
                                    Modifiez régulièrement votre mot de passe.
                                </p>
                            </div>
                        </div>

                        <button type="button"
                                onclick="document.getElementById('passwordForm').classList.toggle('hidden')"
                                class="text-blue-600 font-semibold text-sm hover:underline">
                            Modifier
                        </button>
                    </div>

                    <form id="passwordForm"
                          action="{{ route('parametres.password') }}"
                          method="POST"
                          class="hidden mt-5 space-y-4">

                        @csrf

                        <div>
                            <label class="block text-sm font-medium mb-2">Ancien mot de passe</label>
                            <input type="password"
                                   name="current_password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Entrez votre ancien mot de passe"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Nouveau mot de passe</label>
                            <input type="password"
                                   name="password"
                                   required
                                   minlength="8"
                                   autocomplete="new-password"
                                   placeholder="Minimum 8 caractères"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Confirmer le nouveau mot de passe</label>
                            <input type="password"
                                   name="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Confirmez votre nouveau mot de passe"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700">
                            Mettre à jour le mot de passe
                        </button>

                    </form>

                </div>

                <!-- AUTRES SESSIONS -->
                <div class="border border-slate-100 rounded-xl p-5 mb-5">

                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-orange-600 text-2xl">devices</span>

                        <div>
                            <h4 class="font-semibold">Déconnexion des autres sessions</h4>
                            <p class="text-xs text-slate-500">
                                Déconnectez votre compte des autres appareils.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('parametres.sessions') }}"
                          method="POST"
                          class="space-y-4">

                        @csrf

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Mot de passe actuel
                            </label>

                            <input type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Confirmez votre mot de passe"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl">
                            Déconnecter les autres sessions
                        </button>

                    </form>

                </div>

                <!-- PROTECTION -->
                <div class="flex items-center justify-between gap-4 border border-slate-100 rounded-xl p-5">

                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-green-600 text-2xl">verified_user</span>

                        <div>
                            <h4 class="font-semibold">Protection des données</h4>
                            <p class="text-xs text-slate-500">
                                Vos informations académiques sont protégées.
                            </p>
                        </div>
                    </div>

                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                        Activée
                    </span>

                </div>

            </section>

            <!-- NOTIFICATIONS -->
            <section class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">

                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined">notifications</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg">Notifications</h3>
                        <p class="text-sm text-slate-500">
                            Gérez les alertes et les notifications.
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <div>
                            <p class="font-medium text-sm">Notifications générales</p>
                            <p class="text-xs text-slate-500">Recevoir les informations importantes.</p>
                        </div>
                        <input type="checkbox" checked class="w-5 h-5 accent-blue-600">
                    </label>

                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <div>
                            <p class="font-medium text-sm">Alertes de sécurité</p>
                            <p class="text-xs text-slate-500">Être informé des activités inhabituelles.</p>
                        </div>
                        <input type="checkbox" checked class="w-5 h-5 accent-blue-600">
                    </label>

                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <div>
                            <p class="font-medium text-sm">Notifications par e-mail</p>
                            <p class="text-xs text-slate-500">Recevoir les notifications par courrier électronique.</p>
                        </div>
                        <input type="checkbox" class="w-5 h-5 accent-blue-600">
                    </label>

                </div>

            </section>

            <!-- PREFERENCES -->
            <section class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">

                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined">tune</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg">Préférences de l'application</h3>
                        <p class="text-sm text-slate-500">
                            Personnalisez votre environnement de travail.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">Langue de l'application</label>

                        <select class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-blue-500">
                            <option selected>Français</option>
                            <option>English</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Format des documents</label>

                        <select class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-blue-500">
                            <option selected>PDF</option>
                            <option>Excel</option>
                        </select>
                    </div>

                </div>

            </section>

            <!-- INFORMATIONS SYSTEME -->
            <section class="bg-blue-50 border border-blue-100 rounded-2xl p-6 mb-8">

                <div class="flex items-center gap-3 mb-3">
                    <span class="material-symbols-outlined text-blue-700 text-2xl">info</span>
                    <h3 class="font-bold text-blue-900">À propos d'EduSecure</h3>
                </div>

                <div class="flex flex-col md:flex-row md:justify-between gap-3 text-sm text-slate-600">
                    <p>Application : GradeScanner Pro</p>
                    <p>Version : 1.0.0</p>
                    <p>Statut : <span class="text-green-600 font-semibold">Opérationnel</span></p>
                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-8 pt-6 border-t border-slate-200 text-center text-xs text-slate-400">
                © {{ date('Y') }} EduSecure - GradeScanner Pro. Tous droits réservés.
            </footer>

        </div>

    </main>

</div>

</body>
</html>
