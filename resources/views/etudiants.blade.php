
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Gestion des étudiants</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background: #f8fafc;
        }
    </style>
</head>

<body class="flex min-h-screen">

    <!-- MENU LATERAL -->
    <aside class="w-64 bg-white shadow-lg p-5 hidden md:block">
        <h1 class="text-2xl font-bold text-green-700 mb-10">
            EduSecure
        </h1>

        <nav class="space-y-3">
            <a href="{{ route('dashboard') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Tableau de bord
            </a>

            <a href="{{ route('modules') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Modules
            </a>

            <a href="{{ route('enseignants') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Enseignants
            </a>

            <a href="{{ route('evaluation') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Évaluations
            </a>

            <a href="{{ route('etudiants') }}"
               class="block p-3 rounded-lg bg-green-100 text-green-700 font-semibold">
                Étudiants
            </a>

            <a href="{{ route('validation') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Validation
            </a>

            <a href="{{ route('exportation') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Exportation
            </a>

            <a href="{{ route('profils') }}"
               class="block p-3 rounded-lg hover:bg-green-50">
                Profils
            </a>
        </nav>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-6 md:p-10">

        <!-- EN-TETE -->
        <div class="flex flex-wrap justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Gestion des étudiants
                </h2>

                <p class="text-gray-500 mt-2">
                    Ajouter, modifier et gérer les étudiants.
                </p>
            </div>

            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg">
                Administration
            </span>
        </div>

        <!-- MESSAGES -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">
                    Veuillez corriger les erreurs suivantes :
                </p>

                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORMULAIRE D'AJOUT -->
        <section class="bg-white rounded-xl shadow p-6 mb-8">

            <h3 class="text-xl font-semibold text-gray-800 mb-2">
                Ajouter un étudiant
            </h3>

            <p class="text-sm text-gray-500 mb-6">
                Un compte de connexion sera créé automatiquement si vous renseignez
                une adresse e-mail disponible.
            </p>

            <form action="{{ route('etudiants.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- CLASSE -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Classe *
                        </label>

                        <select name="classe_id"
                                class="w-full border rounded-lg p-3"
                                required>
                            <option value="">Choisir une classe</option>

                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}"
                                    {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }} - {{ $classe->niveau }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- MATRICULE -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Matricule *
                        </label>

                        <input type="text"
                               name="matricule"
                               value="{{ old('matricule') }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="Ex : ETU001"
                               required>
                    </div>

                    <!-- PRENOM -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Prénom *
                        </label>

                        <input type="text"
                               name="prenom"
                               value="{{ old('prenom') }}"
                               class="w-full border rounded-lg p-3"
                               required>
                    </div>

                    <!-- NOM -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Nom *
                        </label>

                        <input type="text"
                               name="nom"
                               value="{{ old('nom') }}"
                               class="w-full border rounded-lg p-3"
                               required>
                    </div>

                    <!-- SEXE -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Sexe
                        </label>

                        <select name="sexe"
                                class="w-full border rounded-lg p-3">
                            <option value="">Choisir</option>
                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>
                                Masculin
                            </option>
                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>
                                Féminin
                            </option>
                        </select>
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Adresse e-mail
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="exemple@email.com">
                    </div>

                    <!-- TELEPHONE -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Téléphone
                        </label>

                        <input type="text"
                               name="telephone"
                               value="{{ old('telephone') }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="77 123 45 67">
                    </div>

                    <!-- DATE DE NAISSANCE -->
                    <div>
                        <label class="block text-gray-700 mb-2">
                            Date de naissance
                        </label>

                        <input type="date"
                               name="date_naissance"
                               value="{{ old('date_naissance') }}"
                               class="w-full border rounded-lg p-3">
                    </div>

                </div>

                <button type="submit"
                        class="mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">
                    Enregistrer l'étudiant
                </button>
            </form>
        </section>

        <!-- LISTE DES ETUDIANTS -->
        <section class="bg-white rounded-xl shadow p-6">

            <div class="flex flex-wrap justify-between items-center mb-6 gap-3">
                <h3 class="text-xl font-semibold text-gray-800">
                    Liste des étudiants
                </h3>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg">
                    {{ $etudiants->count() }} étudiant(s)
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="p-3">Matricule</th>
                            <th class="p-3">Prénom</th>
                            <th class="p-3">Nom</th>
                            <th class="p-3">Classe</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Compte étudiant</th>
                            <th class="p-3">Téléphone</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($etudiants as $etudiant)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $etudiant->matricule }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->prenom }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->nom }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->classe->nom ?? 'Non définie' }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->email ?? '-' }}
                                </td>

                                <!-- STATUT DU COMPTE -->
                                <td class="p-3">
                                    @if($etudiant->user)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Compte créé
                                        </span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                                            Sans compte
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->telephone ?? '-' }}
                                </td>

                                <td class="p-3">

                                    <!-- MODIFICATION -->
                                    <details class="mb-3">
                                        <summary class="cursor-pointer text-blue-600 font-semibold">
                                            Modifier
                                        </summary>

                                        <form action="{{ route('etudiants.update', $etudiant->id) }}"
                                              method="POST"
                                              class="mt-3 bg-gray-50 p-4 rounded-lg space-y-3">

                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Matricule
                                                </label>

                                                <input type="text"
                                                       name="matricule"
                                                       value="{{ $etudiant->matricule }}"
                                                       class="w-full border p-2 rounded"
                                                       required>
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Prénom
                                                </label>

                                                <input type="text"
                                                       name="prenom"
                                                       value="{{ $etudiant->prenom }}"
                                                       class="w-full border p-2 rounded"
                                                       required>
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Nom
                                                </label>

                                                <input type="text"
                                                       name="nom"
                                                       value="{{ $etudiant->nom }}"
                                                       class="w-full border p-2 rounded"
                                                       required>
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Classe
                                                </label>

                                                <select name="classe_id"
                                                        class="w-full border p-2 rounded"
                                                        required>

                                                    @foreach($classes as $classe)
                                                        <option value="{{ $classe->id }}"
                                                            {{ $etudiant->classe_id == $classe->id ? 'selected' : '' }}>
                                                            {{ $classe->nom }} - {{ $classe->niveau }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Sexe
                                                </label>

                                                <select name="sexe"
                                                        class="w-full border p-2 rounded">
                                                    <option value="">
                                                        Non renseigné
                                                    </option>

                                                    <option value="M"
                                                        {{ $etudiant->sexe == 'M' ? 'selected' : '' }}>
                                                        Masculin
                                                    </option>

                                                    <option value="F"
                                                        {{ $etudiant->sexe == 'F' ? 'selected' : '' }}>
                                                        Féminin
                                                    </option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Email
                                                </label>

                                                <input type="email"
                                                       name="email"
                                                       value="{{ $etudiant->email }}"
                                                       class="w-full border p-2 rounded">
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Téléphone
                                                </label>

                                                <input type="text"
                                                       name="telephone"
                                                       value="{{ $etudiant->telephone }}"
                                                       class="w-full border p-2 rounded">
                                            </div>

                                            <div>
                                                <label class="block text-sm mb-1">
                                                    Date de naissance
                                                </label>

                                                <input type="date"
                                                       name="date_naissance"
                                                       value="{{ $etudiant->date_naissance }}"
                                                       class="w-full border p-2 rounded">
                                            </div>

                                            <button type="submit"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                                Enregistrer les modifications
                                            </button>

                                        </form>
                                    </details>

                                    <!-- SUPPRESSION -->
                                    <form action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold">
                                            Supprimer
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="p-6 text-center text-gray-500">
                                    Aucun étudiant enregistré pour le moment.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </section>

    </main>

</body>
</html>
