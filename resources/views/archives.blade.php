
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Archives</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lexend', sans-serif; }
    </style>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-6xl mx-auto p-6">

        <header class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Archives</h1>
                <p class="text-slate-500 mt-2">Consultez les anciens documents et résultats archivés.</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 text-center">
                Retour au tableau de bord
            </a>
        </header>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-sm text-slate-500">Documents archivés</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-2">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-sm text-slate-500">Années académiques</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2">0</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-sm text-slate-500">Espace utilisé</p>
                <h2 class="text-3xl font-bold text-purple-600 mt-2">0 Mo</h2>
            </div>

        </div>

        <!-- Liste des archives -->
        <section class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Documents archivés</h2>
                    <p class="text-sm text-slate-500 mt-1">Historique des documents de notes.</p>
                </div>

                <input type="text"
                       placeholder="Rechercher une archive..."
                       class="border border-slate-200 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-sm">
                            <th class="p-4">Document</th>
                            <th class="p-4">Année académique</th>
                            <th class="p-4">Date d'archivage</th>
                            <th class="p-4">Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-400">
                                Aucune archive disponible pour le moment.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </div>

</body>
</html>
