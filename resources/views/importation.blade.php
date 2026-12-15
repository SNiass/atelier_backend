
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradeScanner - Importation</title>

    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#135bec",
                        "background-light": "#f6f6f8"
                    },
                    fontFamily: {
                        display: ["Lexend", "sans-serif"]
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background-light text-[#0d121b] min-h-screen">

<header class="sticky top-0 z-50 flex items-center justify-between border-b bg-white px-6 lg:px-10 py-4 shadow-sm">

    <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-primary text-3xl">document_scanner</span>
        <h2 class="text-xl font-bold">GradeScanner</h2>
    </div>

    <!-- Navigation corrigée -->
    <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary">
            Tableau de bord
        </a>

        <a href="{{ route('importation') }}" class="text-primary">
            Importation
        </a>

        <a href="{{ route('validation') }}" class="text-gray-500 hover:text-primary">
            Validation
        </a>

        <a href="{{ route('exportation') }}" class="text-gray-500 hover:text-primary">
            Exportation
        </a>

        <a href="{{ route('parametres') }}" class="text-gray-500 hover:text-primary">
            Paramètres
        </a>
    </nav>

    <div class="hidden lg:block text-right">
        <p class="text-sm font-bold">Prof. Martin Dubois</p>
        <p class="text-xs text-gray-500">Département Informatique</p>
    </div>
</header>

<main class="max-w-[1200px] mx-auto p-4 sm:p-6 lg:p-10">

    <!-- Fil d'Ariane -->
    <div class="flex items-center gap-2 text-sm mb-6">
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary">
            Accueil
        </a>

        <span class="material-symbols-outlined text-base">chevron_right</span>

        <span class="font-medium">Importation</span>
    </div>

    <!-- Titre -->
    <div class="flex flex-col md:flex-row justify-between gap-6 items-start md:items-end border-b pb-6 mb-6">

        <div>
            <h1 class="text-3xl font-bold">Nouvelle Importation</h1>
            <p class="text-gray-500 mt-2">
                Numérisez, taguez et archivez les feuilles de notes.
            </p>
        </div>

        <div class="flex items-center gap-3 text-sm font-medium">
            <span class="text-primary">① Upload</span>
            <span class="text-gray-300">━━━━</span>
            <span class="text-gray-400">② Détails</span>
            <span class="text-gray-300">━━━━</span>
            <span class="text-gray-400">③ Validation</span>
        </div>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Erreurs de validation -->
    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-300 p-4 text-red-700">
            <p class="font-bold mb-2">Veuillez corriger les erreurs suivantes :</p>

            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('importation.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Documents -->
            <section class="lg:col-span-7 bg-white rounded-xl shadow-sm border p-6">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold">Documents source</h3>

                    <span class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold">
                        OCR AUTO
                    </span>
                </div>

                <label class="min-h-[300px] flex flex-col items-center justify-center gap-5 rounded-lg border-2 border-dashed border-gray-300 bg-[#f8f9fc] p-8 text-center cursor-pointer hover:border-primary">

                    <span class="material-symbols-outlined text-primary text-5xl">
                        cloud_upload
                    </span>

                    <div>
                        <p class="text-lg font-bold">Glissez vos fichiers ici</p>
                        <p class="text-sm text-gray-500">
                            ou cliquez pour parcourir votre ordinateur
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <span class="bg-white border rounded px-3 py-1 text-xs">PDF</span>
                        <span class="bg-white border rounded px-3 py-1 text-xs">JPG</span>
                        <span class="bg-white border rounded px-3 py-1 text-xs">PNG</span>
                    </div>

                    <p class="text-xs text-gray-500">Maximum 25 Mo par fichier</p>

                    <input
                        type="file"
                        name="documents[]"
                        multiple
                        accept=".pdf,.jpg,.jpeg,.png"
                        class="hidden"
                        id="documents"
                        required
                    >
                </label>

                <div id="file-list" class="mt-5 space-y-2">
                    <p class="font-bold text-sm">Fichiers sélectionnés</p>
                    <p class="text-sm text-gray-500">Aucun fichier sélectionné.</p>
                </div>
            </section>

            <!-- Catégorisation -->
            <section class="lg:col-span-5 bg-white rounded-xl shadow-sm border p-6">

                <div class="flex items-center gap-3 border-b pb-4 mb-6">
                    <span class="material-symbols-outlined text-primary text-3xl">
                        tune
                    </span>

                    <div>
                        <h3 class="text-lg font-bold">Catégorisation</h3>
                        <p class="text-xs text-gray-500">
                            Informations liées aux notes extraites.
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Département
                        </label>

                        <select name="departement" required class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]">
                            <option value="">Sélectionner un département</option>

                            <option value="Informatique" {{ old('departement') == 'Informatique' ? 'selected' : '' }}>
                                Informatique
                            </option>

                            <option value="Mathématiques" {{ old('departement') == 'Mathématiques' ? 'selected' : '' }}>
                                Mathématiques
                            </option>

                            <option value="Physique" {{ old('departement') == 'Physique' ? 'selected' : '' }}>
                                Physique
                            </option>

                            <option value="Biologie" {{ old('departement') == 'Biologie' ? 'selected' : '' }}>
                                Biologie
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Filière
                            </label>

                            <select name="filiere" required class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]">
                                <option value="">Filière</option>

                                <option value="Génie Logiciel" {{ old('filiere') == 'Génie Logiciel' ? 'selected' : '' }}>
                                    Génie Logiciel
                                </option>

                                <option value="Big Data" {{ old('filiere') == 'Big Data' ? 'selected' : '' }}>
                                    Big Data
                                </option>

                                <option value="Systèmes Embarqués" {{ old('filiere') == 'Systèmes Embarqués' ? 'selected' : '' }}>
                                    Systèmes Embarqués
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Semestre
                            </label>

                            <select name="semestre" required class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]">
                                <option value="">Choisir</option>

                                <option value="S1" {{ old('semestre') == 'S1' ? 'selected' : '' }}>S1</option>
                                <option value="S2" {{ old('semestre') == 'S2' ? 'selected' : '' }}>S2</option>
                                <option value="S3" {{ old('semestre') == 'S3' ? 'selected' : '' }}>S3</option>
                                <option value="S4" {{ old('semestre') == 'S4' ? 'selected' : '' }}>S4</option>
                            </select>
                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Module
                        </label>

                        <select name="module" required class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]">
                            <option value="">Choisir un module</option>

                            <option value="Algorithmique Avancée" {{ old('module') == 'Algorithmique Avancée' ? 'selected' : '' }}>
                                Algorithmique Avancée
                            </option>

                            <option value="Base de Données Relationnelles" {{ old('module') == 'Base de Données Relationnelles' ? 'selected' : '' }}>
                                Base de Données Relationnelles
                            </option>

                            <option value="Développement Web" {{ old('module') == 'Développement Web' ? 'selected' : '' }}>
                                Développement Web
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Date de l'examen
                        </label>

                        <input
                            type="date"
                            name="date_examen"
                            value="{{ old('date_examen') }}"
                            required
                            class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        >
                    </div>

                    <label class="flex items-center gap-3 text-sm">
                        <input
                            type="checkbox"
                            name="appliquer_tous"
                            value="1"
                            {{ old('appliquer_tous', '1') ? 'checked' : '' }}
                            class="rounded text-primary"
                        >

                        Appliquer ces informations à tous les fichiers
                    </label>

                </div>
            </section>
        </div>

        <!-- Barre d'action -->
        <div class="sticky bottom-4 mt-8 bg-white border rounded-xl shadow-lg p-4 flex flex-col sm:flex-row justify-between items-center gap-4">

            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-3xl">
                    auto_awesome
                </span>

                <div>
                    <p class="text-sm font-bold">Prêt à numériser</p>
                    <p class="text-xs text-gray-500" id="file-count">
                        0 fichier sélectionné
                    </p>
                </div>
            </div>

            <div class="flex gap-3">

                <a href="{{ route('dashboard') }}" class="px-5 py-3 rounded-lg border font-semibold text-sm hover:bg-gray-50">
                    Annuler
                </a>

                <button type="submit" class="px-5 py-3 rounded-lg bg-primary text-white font-bold text-sm hover:bg-blue-700 flex items-center gap-2">
                    <span class="material-symbols-outlined">document_scanner</span>
                    Numériser et Enregistrer
                </button>

            </div>
        </div>

    </form>
</main>

<script>
    const input = document.getElementById('documents');
    const fileList = document.getElementById('file-list');
    const fileCount = document.getElementById('file-count');

    input.addEventListener('change', function () {

        fileList.innerHTML = '<p class="font-bold text-sm mb-2">Fichiers sélectionnés</p>';

        const files = Array.from(this.files);

        fileCount.textContent = files.length +
            (files.length > 1 ? ' fichiers sélectionnés' : ' fichier sélectionné');

        if (files.length === 0) {
            fileList.innerHTML += '<p class="text-sm text-gray-500">Aucun fichier sélectionné.</p>';
            return;
        }

        files.forEach(file => {

            const item = document.createElement('div');
            item.className = 'flex items-center gap-3 border rounded-lg p-3 text-sm';

            const name = document.createElement('span');
            name.className = 'font-medium truncate';
            name.textContent = file.name;

            const size = document.createElement('span');
            size.className = 'text-gray-500 ml-auto whitespace-nowrap';
            size.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' Mo';

            item.append(name, size);
            fileList.appendChild(item);
        });
    });
</script>

</body>
</html>
