
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Espace Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<header class="bg-green-800 text-white p-5">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">EduSecure</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-white text-green-800 px-4 py-2 rounded-lg">
                Déconnexion
            </button>
        </form>
    </div>
</header>

<main class="max-w-6xl mx-auto p-6">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Bienvenue, {{ $etudiant->prenom }} {{ $etudiant->nom }}
    </h2>

    <p class="text-gray-500 mb-6">Votre espace personnel étudiant</p>

    <div class="grid md:grid-cols-3 gap-4 mb-8">

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500">Matricule</p>
            <h3 class="text-xl font-bold">{{ $etudiant->matricule }}</h3>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500">Moyenne générale</p>
            <h3 class="text-2xl font-bold text-green-700">
                {{ $moyenneGenerale !== null ? $moyenneGenerale.'/20' : 'Non disponible' }}
            </h3>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500">Décision du jury</p>
            <h3 class="text-xl font-bold">
                @if($deliberation)
                    {{ $deliberation->decision === 'admis' ? 'Admis' : 'Ajourné' }}
                @else
                    En attente
                @endif
            </h3>
        </div>

    </div>

    <section class="bg-white rounded-xl shadow p-6 mb-8">
        <h3 class="text-xl font-bold mb-4">Mes informations</h3>

        <div class="grid md:grid-cols-2 gap-4">
            <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
            <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
            <p><strong>Email :</strong> {{ $etudiant->email ?? 'Non renseigné' }}</p>
            <p><strong>Classe :</strong> {{ $etudiant->classe->nom ?? 'Non renseignée' }}</p>
            <p><strong>Filière :</strong> {{ $etudiant->classe->filiere->nom ?? 'Non renseignée' }}</p>
        </div>
    </section>

    <section class="bg-white rounded-xl shadow p-6 mb-8">
        <h3 class="text-xl font-bold mb-4">Mes notes validées</h3>

        @if($notes->isEmpty())
            <p class="text-gray-500">Aucune note validée pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3">Module</th>
                            <th class="p-3">Évaluation</th>
                            <th class="p-3">Note</th>
                            <th class="p-3">Appréciation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                            <tr class="border-b">
                                <td class="p-3">
                                    {{ $note->evaluation->module->nom ?? 'Non renseigné' }}
                                </td>
                                <td class="p-3">
                                    {{ $note->evaluation->titre ?? 'Non renseigné' }}
                                </td>
                                <td class="p-3 font-bold text-green-700">
                                    {{ $note->note }}/20
                                </td>
                                <td class="p-3">
                                    {{ $note->appreciation ?? 'Aucune' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="bg-white rounded-xl shadow p-6">
        <h3 class="text-xl font-bold mb-4">Décision et appréciation du jury</h3>

        @if($deliberation)
            <p class="mb-2">
                <strong>Décision :</strong>
                {{ $deliberation->decision === 'admis' ? 'Admis' : 'Ajourné' }}
            </p>

            <p class="mb-2">
                <strong>Appréciation :</strong>
                {{ $deliberation->appreciation ?? 'Aucune appréciation' }}
            </p>

            <p>
                <strong>Date :</strong>
                {{ $deliberation->date_deliberation }}
            </p>
        @else
            <p class="text-gray-500">
                Le jury n'a pas encore enregistré votre décision.
            </p>
        @endif
    </section>

</main>

</body>
</html>
