
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradeScanner - Scanner / Upload</title>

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
        body { font-family: 'Lexend', sans-serif; }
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

    <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary">Tableau de bord</a>
        <a href="{{ route('importation') }}" class="text-gray-500 hover:text-primary">Importation</a>
        <a href="{{ route('scanner.upload') }}" class="text-primary">Scanner / Upload</a>
        <a href="{{ route('feuilles-notes') }}" class="text-gray-500 hover:text-primary">Feuilles de notes</a>
        <a href="{{ route('archives') }}" class="text-gray-500 hover:text-primary">Archives</a>
    </nav>

    <div class="hidden lg:block text-right">
        <p class="text-sm font-bold">Prof. Martin Dubois</p>
        <p class="text-xs text-gray-500">Département Informatique</p>
    </div>
</header>

<main class="max-w-[1100px] mx-auto p-4 sm:p-6 lg:p-10">

    <div class="flex items-center gap-2 text-sm mb-6">
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary">Accueil</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="font-medium">Scanner / Upload</span>
    </div>

    <div class="border-b pb-6 mb-6">
        <h1 class="text-3xl font-bold">Scanner et importer des documents</h1>
        <p class="text-gray-500 mt-2">
            Téléversez vos feuilles de notes pour les enregistrer dans GradeScanner.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-300 p-4 text-red-700">
            <p class="font-bold mb-2">Erreur lors de l'enregistrement :</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('scanner.upload.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <section class="bg-white rounded-xl shadow-sm border p-6 mb-6">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold">Documents à numériser</h2>
                    <p class="text-sm text-gray-500 mt-1">Sélectionnez un ou plusieurs documents.</p>
                </div>

                <span class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold">
                    OCR AUTO
                </span>
            </div>

            <label for="documents"
                class="min-h-[280px] flex flex-col items-center justify-center gap-5 rounded-xl border-2 border-dashed border-gray-300 bg-[#f8f9fc] p-8 text-center cursor-pointer hover:border-primary">

                <span class="material-symbols-outlined text-primary text-6xl">cloud_upload</span>

                <div>
                    <p class="text-xl font-bold">Déposez vos feuilles de notes ici</p>
                    <p class="text-sm text-gray-500 mt-2">
                        Ou cliquez pour sélectionner les fichiers.
                    </p>
                </div>

                <div class="flex gap-3">
                    <span class="bg-white border rounded px-3 py-1 text-xs">PDF</span>
                    <span class="bg-white border rounded px-3 py-1 text-xs">JPG</span>
                    <span class="bg-white border rounded px-3 py-1 text-xs">PNG</span>
                </div>

                <p class="text-xs text-gray-500">Maximum 25 Mo par fichier.</p>

                <input
                    type="file"
                    id="documents"
                    name="documents[]"
                    multiple
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="hidden"
                    required
                >
            </label>

            <div id="file-list" class="mt-5 space-y-3">
                <p class="font-bold text-sm">Fichiers sélectionnés</p>
                <p class="text-sm text-gray-500">Aucun fichier sélectionné.</p>
            </div>

        </section>

        <section class="bg-white rounded-xl shadow-sm border p-6 mb-6">

            <div class="flex items-center gap-3 mb-5">
                <span class="material-symbols-outlined text-primary text-3xl">info</span>
                <div>
                    <h2 class="text-lg font-bold">Informations complémentaires</h2>
                    <p class="text-xs text-gray-500">Les informations pourront être complétées après l'importation.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold mb-2">Département</label>
                    <input
                        type="text"
                        name="departement"
                        value="Non renseigné"
                        class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Filière</label>
                    <input
                        type="text"
                        name="filiere"
                        value="Non renseignée"
                        class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Semestre</label>
                    <input
                        type="text"
                        name="semestre"
                        value="Non renseigné"
                        class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Module</label>
                    <input
                        type="text"
                        name="module"
                        value="Non renseigné"
                        class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Date d'examen</label>
                    <input
                        type="date"
                        name="date_examen"
                        value="{{ now()->format('Y-m-d') }}"
                        class="w-full h-12 rounded-lg border-gray-300 bg-[#f8f9fc]"
                        required
                    >
                </div>

            </div>
        </section>

        <div class="bg-white border rounded-xl shadow-lg p-5 flex flex-col sm:flex-row justify-between items-center gap-4">

            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-3xl">auto_awesome</span>
                <div>
                    <p class="text-sm font-bold">Prêt à enregistrer</p>
                    <p class="text-xs text-gray-500" id="file-count">0 fichier sélectionné</p>
                </div>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-3 rounded-lg border font-semibold text-sm hover:bg-gray-50">
                    Annuler
                </a>

                <button
                    type="submit"
                    id="submit-button"
                    class="px-5 py-3 rounded-lg bg-primary text-white font-bold text-sm hover:bg-blue-700 flex items-center gap-2">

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
