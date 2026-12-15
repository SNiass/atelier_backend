
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin - EduSecure</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-5xl mx-auto bg-white p-8 rounded-xl shadow">

    <div class="flex justify-between items-center mb-5 no-print">
        <a href="{{ route('bulletins') }}" class="text-green-700 font-semibold">
            ← Retour aux étudiants
        </a>

        <div class="flex gap-3">
            <button onclick="window.print()"
                class="bg-green-700 text-white px-5 py-2 rounded-lg">
                Imprimer le bulletin
            </button>

            <a href="{{ route('bulletins.telecharger', $etudiant->id) }}"
                class="bg-blue-700 text-white px-5 py-2 rounded-lg">
                Télécharger en PDF
            </a>
        </div>
    </div>

    <div class="text-center border-b-2 border-green-700 pb-5 mb-6">
        <h1 class="text-3xl font-bold text-green-800">EDUSECURE</h1>
        <h2 class="text-xl font-semibold mt-2">BULLETIN DE NOTES</h2>
        <p class="text-gray-600">Année académique 2026-2027</p>
    </div>

    <h3 class="font-bold text-lg mb-3">Informations de l'étudiant</h3>

    <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg mb-6">
        <p><strong>Matricule :</strong> {{ $etudiant->matricule }}</p>
        <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
        <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
        <p><strong>Classe :</strong> {{ $etudiant->classe->nom ?? 'Non renseignée' }}</p>
        <p><strong>Filière :</strong> {{ $etudiant->classe->filiere->nom ?? 'Non renseignée' }}</p>
    </div>

    <h3 class="font-bold text-lg mb-3">Résultats académiques</h3>

    <table class="w-full border-collapse mb-6">
        <thead>
            <tr class="bg-green-800 text-white">
                <th class="border p-3">Module</th>
                <th class="border p-3">Coefficient</th>
                <th class="border p-3">Moyenne</th>
                <th class="border p-3">Nombre de notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matieres as $matiere)
                <tr>
                    <td class="border p-3">{{ $matiere['module'] }}</td>
                    <td class="border p-3 text-center">{{ $matiere['coefficient'] }}</td>
                    <td class="border p-3 text-center">{{ $matiere['moyenne'] }}/20</td>
                    <td class="border p-3 text-center">{{ $matiere['nombre_notes'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border p-4 text-center">
                        Aucune note validée pour cet étudiant.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-right text-xl font-bold mb-6">
        Moyenne générale :
        {{ $moyenneGenerale !== null ? $moyenneGenerale . '/20' : 'Non disponible' }}
    </div>

    <div class="border rounded-lg p-4 mb-8">
        <h3 class="font-bold text-lg mb-3">Décision du jury</h3>

        @if($etudiant->deliberation)
            <p>
                <strong>Décision :</strong>
                {{ $etudiant->deliberation->decision === 'admis' ? 'Admis' : 'Ajourné' }}
            </p>
            <p class="mt-2">
                <strong>Appréciation :</strong>
                {{ $etudiant->deliberation->appreciation ?? 'Aucune appréciation' }}
            </p>
            <p class="mt-2">
                <strong>Date :</strong>
                {{ $etudiant->deliberation->date_deliberation?->format('d/m/Y') }}
            </p>
        @else
            <p class="text-orange-600">En attente de délibération du jury.</p>
        @endif
    </div>

    <div class="grid grid-cols-2 gap-10 mt-12 text-center">
        <div>
            <p class="font-bold">Le Responsable</p>
            <p class="mt-16">Signature</p>
        </div>
        <div>
            <p class="font-bold">Le Président du Jury</p>
            <p class="mt-16">Signature</p>
        </div>
    </div>

    <p class="text-center text-gray-500 text-sm mt-12">
        EduSecure - Bulletin généré par le système de gestion académique.
    </p>

</div>
</body>
</html>
