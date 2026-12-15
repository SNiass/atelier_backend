
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradeSafe - Gestion des enseignants</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background: #f6f6f8;
        }
    </style>
</head>

<body class="text-slate-800">

<div class="flex min-h-screen">

    <!-- MENU LATERAL -->
    <aside class="w-64 bg-white border-r border-slate-200 p-6 hidden md:block">

        <h1 class="text-2xl font-bold text-blue-600">GradeSafe</h1>
        <p class="text-xs text-slate-400 mt-1">Admin Console</p>

        <nav class="mt-10 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Tableau de bord
            </a>

            <a href="{{ route('modules') }}"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Modules
            </a>

            <a href="{{ route('enseignants') }}"
               class="block p-3 rounded-lg bg-blue-50 text-blue-600 font-semibold">
                Enseignants
            </a>

            <a href="#"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Évaluations
            </a>

            <a href="{{ route('validation') }}"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Validation
            </a>

            <a href="{{ route('exportation') }}"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Archives
            </a>

            <a href="{{ route('profils') }}"
               class="block p-3 rounded-lg hover:bg-slate-100">
                Paramètres
            </a>

        </nav>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-6 md:p-10">

        <!-- EN-TETE -->
        <header class="mb-8">
            <p class="text-sm text-slate-500">Gestion académique</p>

            <h2 class="text-3xl font-bold mt-2">
                Gestion des enseignants
            </h2>

            <p class="text-slate-500 mt-2">
                Enregistrez et consultez les enseignants de votre établissement.
            </p>
        </header>

        <!-- MESSAGE DE SUCCES -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERREURS -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- FORMULAIRE -->
            <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <h3 class="text-lg font-semibold mb-2">
                    Nouvel enseignant
                </h3>

                <p class="text-sm text-slate-500 mb-6">
                    Renseignez les informations de l'enseignant.
                </p>

                <form action="{{ route('enseignants.store') }}"
                      method="POST"
                      class="space-y-4">

                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Matricule *
                        </label>

                        <input type="text"
                               name="matricule"
                               value="{{ old('matricule') }}"
                               required
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Prénom *
                        </label>

                        <input type="text"
                               name="prenom"
                               value="{{ old('prenom') }}"
                               required
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Nom *
                        </label>

                        <input type="text"
                               name="nom"
                               value="{{ old('nom') }}"
                               required
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Adresse email *
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Téléphone
                        </label>

                        <input type="text"
                               name="telephone"
                               value="{{ old('telephone') }}"
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Spécialité
                        </label>

                        <input type="text"
                               name="specialite"
                               value="{{ old('specialite') }}"
                               class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold p-3 rounded-lg transition">
                        Enregistrer l'enseignant
                    </button>

                </form>
            </section>

            <!-- LISTE DES ENSEIGNANTS -->
            <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

                    <div>
                        <h3 class="text-lg font-semibold">
                            Liste des enseignants
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $enseignants->count() }} enseignant(s) enregistré(s)
                        </p>
                    </div>

                    <span class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold">
                        Total : {{ $enseignants->count() }}
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="p-3">Matricule</th>
                                <th class="p-3">Enseignant</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Téléphone</th>
                                <th class="p-3">Spécialité</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($enseignants as $enseignant)

                                <tr class="hover:bg-slate-50">

                                    <td class="p-3 font-medium">
                                        {{ $enseignant->matricule }}
                                    </td>

                                    <td class="p-3">
                                        {{ $enseignant->prenom }} {{ $enseignant->nom }}
                                    </td>

                                    <td class="p-3">
                                        {{ $enseignant->email }}
                                    </td>

                                    <td class="p-3">
                                        {{ $enseignant->telephone ?? 'Non renseigné' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $enseignant->specialite ?? 'Non renseignée' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">
                                        Aucun enseignant enregistré pour le moment.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
