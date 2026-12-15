
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Feuilles de notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-slate-100 font-sans">

    <div class="max-w-6xl mx-auto p-6">

        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">
                    Feuilles de notes
                </h1>
                <p class="text-slate-500 mt-2">
                    Gestion et consultation des feuilles de notes.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                Retour au tableau de bord
            </a>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">Total des feuilles</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-2">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">Feuilles validées</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">En attente</p>
                <h2 class="text-3xl font-bold text-orange-500 mt-2">0</h2>
            </div>

        </section>

        <section class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        Liste des feuilles de notes
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Retrouvez ici les feuilles importées.
                    </p>
                </div>

                <a href="{{ route('importation') }}"
                   class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 text-center">
                    + Importer une feuille
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-sm">
                            <th class="p-4">Nom du document</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Module</th>
                            <th class="p-4">Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-400">
                                Aucune feuille de notes disponible pour le moment.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </div>

</body>
</html>
