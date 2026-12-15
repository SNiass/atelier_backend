
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Espace Jury</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- En-tête -->
    <header class="bg-green-800 text-white p-5 flex justify-between items-center">
        <h1 class="text-xl font-bold">EduSecure - Espace Jury</h1>
        <span>{{ auth()->user()->name }}</span>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-2">
            Tableau de bord du Jury
        </h2>

        <p class="text-gray-600 mb-6">
            Consultation des notes validées.
        </p>

        <!-- Statistiques -->
        <div class="grid md:grid-cols-2 gap-5 mb-8">

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Nombre de notes validées</p>
                <h3 class="text-3xl font-bold text-green-700">
                    {{ $nombreNotes }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Nombre d'étudiants concernés</p>
                <h3 class="text-3xl font-bold text-green-700">
                    {{ $nombreEtudiants }}
                </h3>
            </div>

        </div>

        <!-- Liste des notes -->
        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-xl font-bold mb-5">
                Notes validées
            </h3>

            <!-- Barre de recherche -->
            <div class="mb-6">

                <label for="rechercheEtudiant"
                       class="block font-semibold text-gray-700 mb-2">
                    Rechercher un étudiant
                </label>

                <input
                    type="text"
                    id="rechercheEtudiant"
                    placeholder="Saisir le nom, le prénom ou le matricule..."
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-600"
                >

                <p id="resultatRecherche"
                   class="text-sm text-gray-500 mt-2">
                </p>

            </div>

            <!-- Tableau -->
            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3">Matricule</th>
                            <th class="p-3">Étudiant</th>
                            <th class="p-3">Évaluation</th>
                            <th class="p-3">Module</th>
                            <th class="p-3">Note / 20</th>
                            <th class="p-3">Statut</th>
                        </tr>
                    </thead>

                    <tbody id="tableauNotes">

                        @forelse($notes as $note)

                            <tr class="border-b ligne-note"
                                data-search="{{ strtolower(($note->etudiant->matricule ?? '') . ' ' . ($note->etudiant->prenom ?? '') . ' ' . ($note->etudiant->nom ?? '')) }}">

                                <td class="p-3">
                                    {{ $note->etudiant->matricule ?? 'Non renseigné' }}
                                </td>

                                <td class="p-3">
                                    {{ $note->etudiant->prenom ?? '' }}
                                    {{ $note->etudiant->nom ?? '' }}
                                </td>

                                <td class="p-3">
                                    {{ $note->evaluation->titre ?? 'Non renseigné' }}
                                </td>

                                <td class="p-3">
                                    {{ $note->evaluation->module->nom ?? 'Non renseigné' }}
                                </td>

                                <td class="p-3 font-bold">
                                    {{ $note->note }}
                                </td>

                                <td class="p-3">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Validée
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="p-5 text-center text-gray-500">
                                    Aucune note validée pour le moment.
                                </td>
                            </tr>

                        @endforelse

                        <tr id="aucunResultat" class="hidden">
                            <td colspan="6"
                                class="p-5 text-center text-red-500">
                                Aucun étudiant trouvé.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Retour -->
        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
               class="text-green-700 font-semibold hover:underline">
                ← Retour au tableau de bord
            </a>
        </div>

    </main>

    <!-- Recherche dynamique -->
    <script>
        const recherche = document.getElementById('rechercheEtudiant');
        const lignes = document.querySelectorAll('.ligne-note');
        const aucunResultat = document.getElementById('aucunResultat');
        const resultatRecherche = document.getElementById('resultatRecherche');

        recherche.addEventListener('input', function () {

            const valeur = this.value.toLowerCase().trim();

            let nombreVisible = 0;

            lignes.forEach(function (ligne) {

                const contenu = ligne.dataset.search;

                if (contenu.includes(valeur)) {
                    ligne.style.display = '';
                    nombreVisible++;
                } else {
                    ligne.style.display = 'none';
                }

            });

            if (aucunResultat) {
                aucunResultat.classList.toggle(
                    'hidden',
                    nombreVisible !== 0 || lignes.length === 0
                );
            }

            resultatRecherche.textContent = valeur === ''
                ? ''
                : nombreVisible + ' résultat(s) trouvé(s).';
        });
    </script>

</body>
</html>
