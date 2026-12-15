
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Modules et Filières</title>

    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#135bec",
                        "background-light": "#f8f9fc"
                    },
                    fontFamily: {
                        display: ["Lexend", "Noto Sans", "sans-serif"]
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
        .section-cachee { display: none; }
    </style>
</head>

<body class="bg-background-light text-gray-900 antialiased">

<div class="min-h-screen">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 flex flex-wrap items-center justify-between gap-4 border-b bg-white/90 px-6 py-3 shadow-sm backdrop-blur-md">
        <div class="flex items-center gap-4">
            <div class="flex size-10 items-center justify-center rounded-lg bg-blue-50 text-primary">
                <span class="material-symbols-outlined text-2xl">school</span>
            </div>
            <div>
                <h2 class="text-lg font-bold">Gestion Académique</h2>
                <p class="text-xs text-gray-500">Portail Administrateur</p>
            </div>
        </div>

        <nav class="hidden md:flex items-center gap-1 rounded-full bg-gray-50 p-1 border">
            <a href="{{ url('/') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-primary">Tableau de bord</a>
            <a href="{{ url('/modules') }}" class="px-4 py-2 text-sm font-bold text-primary bg-white rounded-full shadow">Filières & Modules</a>
            <a href="{{ url('/importation') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-primary">Importation</a>
            <a href="{{ url('/validation') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-primary">Validation</a>
            <a href="{{ url('/profils') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-primary">Paramètres</a>
        </nav>

        <div class="hidden sm:block text-right">
            <p class="text-sm font-bold">{{ auth()->user()->name ?? 'Administrateur' }}</p>
            <p class="text-xs text-gray-500">Administrateur</p>
        </div>
    </header>

    <main class="max-w-[1600px] mx-auto px-4 py-6 md:px-8 lg:px-12">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-2 mb-6 text-sm">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-primary">Accueil</a>
            <span class="text-gray-400">/</span>
            <span class="font-medium text-primary">Gestion Modules et Filières</span>
        </div>

        <!-- TITRE -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl md:text-4xl font-black mb-2">Configuration Académique</h1>
                <p class="text-gray-500 text-lg">
                    Gérez les modules, les filières, les semestres et les responsables pédagogiques.
                </p>
            </div>

            <button onclick="nouveauModule()"
                class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white font-bold text-sm shadow-lg hover:bg-blue-700">
                <span class="material-symbols-outlined">add</span>
                Nouveau Module
            </button>
        </div>

        <!-- MESSAGES -->
        @if(session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold mb-2">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ONGLETS -->
        <div class="mb-6 border-b">
            <div class="flex flex-wrap gap-8">
                <button type="button" onclick="afficherSection('modulesSection', this)"
                    class="onglet flex items-center gap-2 pb-4 text-sm font-bold text-primary border-b-2 border-primary">
                    <span class="material-symbols-outlined">view_module</span>
                    Modules
                </button>

                <button type="button" onclick="afficherSection('filieresSection', this)"
                    class="onglet flex items-center gap-2 pb-4 text-sm text-gray-500">
                    <span class="material-symbols-outlined">schema</span>
                    Filières
                </button>

                <button type="button" onclick="afficherSection('semestresSection', this)"
                    class="onglet flex items-center gap-2 pb-4 text-sm text-gray-500">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Semestres
                </button>

                <button type="button" onclick="afficherSection('responsablesSection', this)"
                    class="onglet flex items-center gap-2 pb-4 text-sm text-gray-500">
                    <span class="material-symbols-outlined">groups</span>
                    Responsables
                </button>
            </div>
        </div>

        <!-- ================================================= -->
        <!-- SECTION MODULES -->
        <!-- ================================================= -->
        <section id="modulesSection">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- TABLEAU DES MODULES -->
                <div class="lg:col-span-8 flex flex-col gap-4">

                    <input id="recherche" type="text"
                        placeholder="Rechercher par code, nom, filière ou responsable..."
                        class="w-full rounded-lg border-none bg-white py-3 px-4 text-sm shadow-sm ring-1 ring-gray-200 focus:ring-2 focus:ring-primary">

                    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-5 py-4">Code</th>
                                        <th class="px-5 py-4">Module</th>
                                        <th class="px-5 py-4">Responsable</th>
                                        <th class="px-5 py-4">Semestre</th>
                                        <th class="px-5 py-4">Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="modulesTable" class="divide-y">
                                    @forelse($modules as $module)
                                        <tr class="module-row hover:bg-blue-50"
                                            data-id="{{ $module->id }}"
                                            data-code="{{ $module->code }}"
                                            data-nom="{{ $module->nom }}"
                                            data-filiere="{{ $module->filiere_id }}"
                                            data-semestre="{{ $module->semestre }}"
                                            data-coefficient="{{ $module->coefficient }}"
                                            data-volume="{{ $module->volume_horaire }}"
                                            data-enseignant="{{ $module->enseignant_id }}">

                                            <td class="px-5 py-4 font-mono text-gray-500">
                                                {{ $module->code }}
                                            </td>

                                            <td class="px-5 py-4">
                                                <strong>{{ $module->nom }}</strong>
                                                <p class="text-xs text-gray-500">
                                                    {{ $module->filiere->nom ?? 'Filière non définie' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-4">
                                                @if($module->enseignant)
                                                    {{ $module->enseignant->prenom }} {{ $module->enseignant->nom }}
                                                @else
                                                    <span class="text-gray-400 italic">Non assigné</span>
                                                @endif
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="bg-gray-100 rounded px-2 py-1 text-xs">
                                                    {{ $module->semestre ?? 'Non défini' }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <button type="button"
                                                        onclick="modifierModule(this.closest('tr'))"
                                                        class="text-primary hover:text-blue-800"
                                                        title="Modifier">
                                                        <span class="material-symbols-outlined">edit</span>
                                                    </button>

                                                    <form action="{{ route('modules.destroy', $module->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce module ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-500 hover:text-red-700" title="Supprimer">
                                                            <span class="material-symbols-outlined">delete</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                                Aucun module enregistré pour le moment.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="border-t bg-gray-50 px-6 py-4 text-xs text-gray-500">
                            {{ $modules->count() }} module(s) enregistré(s).
                        </div>
                    </div>
                </div>

                <!-- FORMULAIRE MODULE -->
                <div class="lg:col-span-4">
                    <div class="sticky top-24 rounded-xl border bg-white shadow-lg">

                        <div class="flex justify-between items-center border-b px-6 py-4">
                            <div>
                                <h3 class="font-bold">Détails du Module</h3>
                                <p class="text-xs text-gray-500" id="formSubtitle">
                                    Création d'un nouveau module
                                </p>
                            </div>

                            <button type="button" onclick="nouveauModule()" class="text-gray-400 hover:text-primary">
                                <span class="material-symbols-outlined">add</span>
                            </button>
                        </div>

                        <form id="moduleForm" action="{{ route('modules.store') }}" method="POST" class="p-6 space-y-5">
                            @csrf

                            <input type="hidden" name="_method" id="moduleMethod" value="POST">

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-2">CODE</label>
                                    <input type="text" name="code" id="code" required
                                        class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm"
                                        placeholder="INF-101">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-2">SEMESTRE</label>
                                    <select name="semestre" id="semestre" required
                                        class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                        <option value="">Choisir</option>
                                        @foreach(['S1','S2','S3','S4','S5','S6'] as $semestre)
                                            <option value="{{ $semestre }}">{{ $semestre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">INTITULÉ DU MODULE</label>
                                <input type="text" name="nom" id="intitule" required
                                    class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm"
                                    placeholder="Exemple : Bases de données">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">FILIÈRE DE RATTACHEMENT</label>
                                <select name="filiere_id" id="filiere" required
                                    class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                    <option value="">Choisir une filière</option>
                                    @foreach($filieres as $filiere)
                                        <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">RESPONSABLE</label>
                                <select name="enseignant_id" id="responsable"
                                    class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                    <option value="">Non assigné</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}">
                                            {{ $enseignant->prenom }} {{ $enseignant->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-2">COEFFICIENT</label>
                                    <input type="number" name="coefficient" id="coefficient"
                                        min="0.1" max="99.99" step="0.01" value="1" required
                                        class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-2">VOLUME HORAIRE</label>
                                    <input type="number" name="volume_horaire" id="volume_horaire"
                                        min="1" class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm"
                                        placeholder="Ex : 30">
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 border-t pt-4">
                                <button type="button" onclick="nouveauModule()"
                                    class="px-4 py-2 text-sm font-bold text-gray-500">
                                    Annuler
                                </button>

                                <button type="submit"
                                    class="rounded-lg bg-primary px-6 py-2 text-sm font-bold text-white hover:bg-blue-700">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================================================= -->
        <!-- SECTION FILIERES -->
        <!-- ================================================= -->
        <section id="filieresSection" class="section-cachee">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1 rounded-xl border bg-white p-6 shadow-sm">
                    <h3 class="font-bold text-lg mb-4">Ajouter une filière</h3>

                    <form action="{{ route('filieres.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">CODE</label>
                            <input type="text" name="code" required
                                class="w-full rounded-lg border-gray-200 text-sm"
                                placeholder="GL">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">NOM DE LA FILIÈRE</label>
                            <input type="text" name="nom" required
                                class="w-full rounded-lg border-gray-200 text-sm"
                                placeholder="Génie Logiciel">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">DESCRIPTION</label>
                            <textarea name="description" rows="3"
                                class="w-full rounded-lg border-gray-200 text-sm"
                                placeholder="Description de la filière"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full rounded-lg bg-primary px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">
                            Ajouter la filière
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 rounded-xl border bg-white shadow-sm overflow-hidden">
                    <div class="border-b px-6 py-4">
                        <h3 class="font-bold text-lg">Liste des filières</h3>
                        <p class="text-xs text-gray-500">Filières enregistrées dans la base de données</p>
                    </div>

                    <div class="divide-y">
                        @forelse($filieres as $filiere)
                            <div class="p-5">
                                <form action="{{ route('filieres.update', $filiere->id) }}"
                                    method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                    @csrf
                                    @method('PUT')

                                    <div class="md:col-span-2">
                                        <label class="block text-xs text-gray-500 mb-1">Code</label>
                                        <input type="text" name="code" value="{{ $filiere->code }}" required
                                            class="w-full rounded-lg border-gray-200 text-sm">
                                    </div>

                                    <div class="md:col-span-4">
                                        <label class="block text-xs text-gray-500 mb-1">Nom</label>
                                        <input type="text" name="nom" value="{{ $filiere->nom }}" required
                                            class="w-full rounded-lg border-gray-200 text-sm">
                                    </div>

                                    <div class="md:col-span-3">
                                        <label class="block text-xs text-gray-500 mb-1">Description</label>
                                        <input type="text" name="description" value="{{ $filiere->description }}"
                                            class="w-full rounded-lg border-gray-200 text-sm">
                                    </div>

                                    <div class="md:col-span-3 flex gap-2">
                                        <button type="submit"
                                            class="flex-1 rounded-lg bg-primary px-3 py-2 text-xs font-bold text-white">
                                            Modifier
                                        </button>
                                </form>

                                        <form action="{{ route('filieres.destroy', $filiere->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Supprimer cette filière ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>

                                    <p class="mt-2 text-xs text-gray-500">
                                        {{ $filiere->modules_count }} module(s) associé(s)
                                    </p>
                            </div>
                        @empty
                            <p class="p-6 text-center text-gray-500">Aucune filière enregistrée.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================= -->
        <!-- SECTION SEMESTRES -->
        <!-- ================================================= -->
        <section id="semestresSection" class="section-cachee">

            <div class="mb-5">
                <h2 class="text-xl font-bold">Organisation par semestre</h2>
                <p class="text-sm text-gray-500">Consultez les modules associés à chaque semestre.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach(['S1','S2','S3','S4','S5','S6'] as $semestre)
                    <div class="rounded-xl border bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-lg">{{ $semestre }}</h3>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-primary">
                                {{ $modules->where('semestre', $semestre)->count() }} module(s)
                            </span>
                        </div>

                        @forelse($modules->where('semestre', $semestre) as $module)
                            <div class="border-t py-3">
                                <p class="font-semibold text-sm">{{ $module->nom }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $module->code }} · {{ $module->filiere->nom ?? 'Sans filière' }}
                                </p>
                            </div>
                        @empty
                            <p class="border-t pt-3 text-sm text-gray-400">
                                Aucun module pour ce semestre.
                            </p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ================================================= -->
        <!-- SECTION RESPONSABLES -->
        <!-- ================================================= -->
        <section id="responsablesSection" class="section-cachee">

            <div class="mb-5">
                <h2 class="text-xl font-bold">Responsables pédagogiques</h2>
                <p class="text-sm text-gray-500">
                    Consultez les enseignants et les modules qui leur sont affectés.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse($enseignants as $enseignant)
                    <div class="rounded-xl border bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex size-12 items-center justify-center rounded-full bg-blue-50 text-primary">
                                <span class="material-symbols-outlined">person</span>
                            </div>

                            <div>
                                <h3 class="font-bold">
                                    {{ $enseignant->prenom }} {{ $enseignant->nom }}
                                </h3>
                                <p class="text-xs text-gray-500">{{ $enseignant->email }}</p>
                            </div>
                        </div>

                        <p class="text-xs font-bold uppercase text-gray-500 mb-2">Modules responsables</p>

                        @forelse($modules->where('enseignant_id', $enseignant->id) as $module)
                            <div class="border-t py-2">
                                <p class="text-sm font-medium">{{ $module->nom }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $module->code }} · {{ $module->semestre }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Aucun module affecté.</p>
                        @endforelse
                    </div>
                @empty
                    <p class="text-gray-500">Aucun enseignant enregistré.</p>
                @endforelse
            </div>

            <div class="mt-6 rounded-xl border border-blue-100 bg-blue-50 p-5">
                <p class="text-sm text-blue-800">
                    Pour affecter un responsable à un module, ouvrez l'onglet
                    <strong>Modules</strong>, choisissez le module puis sélectionnez un enseignant
                    dans le formulaire de modification.
                </p>
            </div>
        </section>

    </main>
</div>

<script>
    // Afficher les différents onglets
    function afficherSection(sectionId, bouton) {
        document.querySelectorAll('main section[id]').forEach(section => {
            section.classList.add('section-cachee');
        });

        document.getElementById(sectionId).classList.remove('section-cachee');

        document.querySelectorAll('.onglet').forEach(onglet => {
            onglet.classList.remove('text-primary', 'font-bold', 'border-b-2', 'border-primary');
            onglet.classList.add('text-gray-500');
        });

        bouton.classList.remove('text-gray-500');
        bouton.classList.add('text-primary', 'font-bold', 'border-b-2', 'border-primary');
    }

    // Préparer le formulaire pour un nouveau module
    function nouveauModule() {
        const form = document.getElementById('moduleForm');

        form.action = "{{ route('modules.store') }}";
        document.getElementById('moduleMethod').value = 'POST';

        form.reset();

        document.getElementById('coefficient').value = '1';
        document.getElementById('formSubtitle').textContent = 'Création d’un nouveau module';

        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Charger les informations d'un module dans le formulaire
    function modifierModule(ligne) {
        const form = document.getElementById('moduleForm');

        form.action = "{{ url('/modules') }}/" + ligne.dataset.id;
        document.getElementById('moduleMethod').value = 'PUT';

        document.getElementById('code').value = ligne.dataset.code;
        document.getElementById('intitule').value = ligne.dataset.nom;
        document.getElementById('filiere').value = ligne.dataset.filiere;
        document.getElementById('semestre').value = ligne.dataset.semestre;
        document.getElementById('coefficient').value = ligne.dataset.coefficient;
        document.getElementById('volume_horaire').value = ligne.dataset.volume || '';
        document.getElementById('responsable').value = ligne.dataset.enseignant || '';

        document.getElementById('formSubtitle').textContent =
            'Modification du module ' + ligne.dataset.code;

        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Recherche dans le tableau
    document.getElementById('recherche').addEventListener('input', function () {
        const recherche = this.value.toLowerCase();

        document.querySelectorAll('.module-row').forEach(ligne => {
            ligne.style.display = ligne.textContent.toLowerCase().includes(recherche)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>