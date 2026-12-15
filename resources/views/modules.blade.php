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
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#135bec",
                        "primary-hover": "#0f4bc4",
                        "background-light": "#f8f9fc",
                        "card-light": "#ffffff",
                        "border-light": "#e7ebf3",
                        "text-main-light": "#0d121b",
                        "text-sec-light": "#4c669a"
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
    </style>
</head>

<body class="bg-background-light text-text-main-light antialiased">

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
            <p class="text-sm font-bold">Administrateur</p>
            <p class="text-xs text-gray-500">Chef de Département</p>
        </div>
    </header>

    <main class="max-w-[1600px] mx-auto px-4 py-6 md:px-8 lg:px-12">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-2 mb-6 text-sm">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-primary flex items-center gap-1">
                <span class="material-symbols-outlined text-lg">home</span>
                Accueil
            </a>
            <span class="text-gray-400">/</span>
            <span class="font-medium text-primary">Gestion Modules et Filières</span>
        </div>

        <!-- TITRE -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl md:text-4xl font-black mb-2">Configuration Académique</h1>
                <p class="text-gray-500 text-lg">
                    Créez et organisez les structures académiques, gérez les programmes et assignez les équipes pédagogiques.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button onclick="document.getElementById('csvFile').click()"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg border bg-white font-bold text-sm hover:bg-gray-50">
                    <span class="material-symbols-outlined">upload_file</span>
                    Importer CSV
                </button>

                <input type="file" id="csvFile" accept=".csv" class="hidden">

                <button onclick="nouveauModule()"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white font-bold text-sm shadow-lg hover:bg-blue-700">
                    <span class="material-symbols-outlined">add</span>
                    Nouveau Module
                </button>
            </div>
        </div>

        <!-- ONGLETS -->
        <div class="mb-6 border-b">
            <div class="flex flex-wrap gap-8">
                <a href="{{ url('/modules') }}" class="relative flex items-center gap-2 pb-4 text-sm font-bold text-primary">
                    <span class="material-symbols-outlined">view_module</span>
                    Modules
                    <span class="absolute bottom-0 left-0 h-0.5 w-full bg-primary"></span>
                </a>

                <a href="#filieres" class="flex items-center gap-2 pb-4 text-sm text-gray-500 hover:text-primary">
                    <span class="material-symbols-outlined">schema</span>
                    Filières
                </a>

                <a href="#semestres" class="flex items-center gap-2 pb-4 text-sm text-gray-500 hover:text-primary">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Semestres
                </a>

                <a href="#responsables" class="flex items-center gap-2 pb-4 text-sm text-gray-500 hover:text-primary">
                    <span class="material-symbols-outlined">groups</span>
                    Responsables
                </a>
            </div>
        </div>

        <!-- CONTENU -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- TABLEAU -->
            <section class="lg:col-span-8 flex flex-col gap-4">

                <div class="flex flex-wrap items-center gap-3">
                    <label class="relative flex-1 min-w-[250px]">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400">search</span>
                        <input id="recherche" type="text"
                            placeholder="Rechercher par code, nom ou responsable..."
                            class="w-full rounded-lg border-none bg-white py-2.5 pl-10 pr-4 text-sm shadow-sm ring-1 ring-gray-200 focus:ring-2 focus:ring-primary">
                    </label>

                    <button class="flex items-center gap-2 px-3 py-2 rounded-lg bg-white text-sm ring-1 ring-gray-200">
                        <span class="material-symbols-outlined text-lg">filter_list</span>
                        Filtres
                    </button>

                    <button class="flex items-center gap-2 px-3 py-2 rounded-lg bg-white text-sm ring-1 ring-gray-200">
                        <span class="material-symbols-outlined text-lg">sort</span>
                        Trier
                    </button>
                </div>

                <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-5 py-4">Code</th>
                                    <th class="px-5 py-4">Module</th>
                                    <th class="px-5 py-4">Responsable</th>
                                    <th class="px-5 py-4">Semestre</th>
                                    <th class="px-5 py-4">Statut</th>
                                    <th class="px-5 py-4 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody id="modulesTable" class="divide-y">

                                <tr class="module-row hover:bg-blue-50 cursor-pointer" onclick="selectionner(this)">
                                    <td class="px-5 py-4 font-mono text-gray-500">INF-101</td>
                                    <td class="px-5 py-4">
                                        <strong>Algorithmique I</strong>
                                        <p class="text-xs text-gray-500">Génie Informatique</p>
                                    </td>
                                    <td class="px-5 py-4">Pr. Benali</td>
                                    <td class="px-5 py-4"><span class="bg-gray-100 rounded px-2 py-1 text-xs">S1</span></td>
                                    <td class="px-5 py-4">
                                        <span class="bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs">● Actif</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="event.stopPropagation(); selectionner(this.closest('tr'))" class="text-gray-500 hover:text-primary">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </td>
                                </tr>

                                <tr class="module-row bg-blue-50 hover:bg-blue-100 cursor-pointer" onclick="selectionner(this)">
                                    <td class="px-5 py-4 font-mono text-gray-500">INF-204</td>
                                    <td class="px-5 py-4">
                                        <strong>Bases de Données</strong>
                                        <p class="text-xs text-gray-500">Génie Logiciel</p>
                                    </td>
                                    <td class="px-5 py-4">Pr. Mansouri</td>
                                    <td class="px-5 py-4"><span class="bg-gray-100 rounded px-2 py-1 text-xs">S3</span></td>
                                    <td class="px-5 py-4">
                                        <span class="bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs">● Actif</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="event.stopPropagation(); selectionner(this.closest('tr'))" class="text-gray-500 hover:text-primary">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </td>
                                </tr>

                                <tr class="module-row hover:bg-blue-50 cursor-pointer" onclick="selectionner(this)">
                                    <td class="px-5 py-4 font-mono text-gray-500">MGT-301</td>
                                    <td class="px-5 py-4">
                                        <strong>Management de Projet</strong>
                                        <p class="text-xs text-gray-500">Management</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-400 italic">Non assigné</td>
                                    <td class="px-5 py-4"><span class="bg-gray-100 rounded px-2 py-1 text-xs">S5</span></td>
                                    <td class="px-5 py-4">
                                        <span class="bg-yellow-50 text-yellow-700 rounded-full px-3 py-1 text-xs">● En attente</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="event.stopPropagation(); selectionner(this.closest('tr'))" class="text-gray-500 hover:text-primary">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </td>
                                </tr>

                                <tr class="module-row hover:bg-blue-50 cursor-pointer opacity-60" onclick="selectionner(this)">
                                    <td class="px-5 py-4 font-mono text-gray-500">ANGL-101</td>
                                    <td class="px-5 py-4">
                                        <strong>Anglais Technique</strong>
                                        <p class="text-xs text-gray-500">Tronc Commun</p>
                                    </td>
                                    <td class="px-5 py-4">Mme Dubois</td>
                                    <td class="px-5 py-4"><span class="bg-gray-100 rounded px-2 py-1 text-xs">S1</span></td>
                                    <td class="px-5 py-4">
                                        <span class="bg-gray-100 text-gray-600 rounded-full px-3 py-1 text-xs">Archivé</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="event.stopPropagation(); selectionner(this.closest('tr'))" class="text-gray-500 hover:text-primary">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-between items-center border-t bg-gray-50 px-6 py-4 text-xs text-gray-500">
                        <span id="resultats">Affichage de 1 à 4 sur 24 résultats</span>
                        <div class="flex gap-3">
                            <button type="button" class="hover:text-primary">Préc.</button>
                            <button type="button" class="hover:text-primary">Suiv.</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FORMULAIRE -->
            <section class="lg:col-span-4">
                <div class="sticky top-24 rounded-xl border bg-white shadow-lg">

                    <div class="flex justify-between items-center border-b px-6 py-4">
                        <div>
                            <h3 class="font-bold">Détails du Module</h3>
                            <p class="text-xs text-gray-500" id="formSubtitle">Modification de INF-204</p>
                        </div>

                        <button type="button" onclick="nouveauModule()" class="text-gray-400 hover:text-primary">
                            <span class="material-symbols-outlined">add</span>
                        </button>
                    </div>

                    <form id="moduleForm" class="p-6 space-y-5" onsubmit="enregistrerModule(event)">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">CODE</label>
                                <input id="code" required class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm" value="INF-204">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">SEMESTRE</label>
                                <select id="semestre" class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                    <option>S1</option>
                                    <option>S2</option>
                                    <option selected>S3</option>
                                    <option>S4</option>
                                    <option>S5</option>
                                    <option>S6</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">INTITULÉ DU MODULE</label>
                            <input id="intitule" required class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm" value="Bases de Données Relationnelles">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">FILIÈRE DE RATTACHEMENT</label>
                            <select id="filiere" class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                <option>Génie Logiciel</option>
                                <option>Réseaux & Télécoms</option>
                                <option>Data Science</option>
                                <option>Génie Informatique</option>
                                <option>Management</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">RESPONSABLE</label>
                            <select id="responsable" class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                                <option>Pr. Mansouri</option>
                                <option>Pr. Benali</option>
                                <option>Mme Dubois</option>
                                <option>Non assigné</option>
                            </select>
                        </div>

                        <label class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer">
                            <input id="actif" type="checkbox" checked class="rounded text-primary">
                            <div>
                                <span class="block text-sm font-bold">Module Actif</span>
                                <span class="block text-xs text-gray-500">Visible pour les étudiants et professeurs</span>
                            </div>
                        </label>

                        <div class="flex justify-end gap-3 border-t pt-4">
                            <button type="button" onclick="nouveauModule()" class="px-4 py-2 text-sm font-bold text-gray-500">
                                Annuler
                            </button>

                            <button type="submit" class="rounded-lg bg-primary px-6 py-2 text-sm font-bold text-white hover:bg-blue-700">
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </main>
</div>

<script>
    let ligneSelectionnee = null;

    function selectionner(ligne) {
        ligneSelectionnee = ligne;

        document.querySelectorAll('.module-row').forEach(row => {
            row.classList.remove('bg-blue-50');
        });

        ligne.classList.add('bg-blue-50');

        const cellules = ligne.querySelectorAll('td');

        document.getElementById('code').value = cellules[0].textContent.trim();
        document.getElementById('intitule').value = cellules[1].querySelector('strong').textContent.trim();
        document.getElementById('filiere').value = cellules[1].querySelector('p').textContent.trim();

        const semestre = cellules[3].textContent.trim();
        document.getElementById('semestre').value = semestre;

        document.getElementById('responsable').value = cellules[2].textContent.trim();

        document.getElementById('actif').checked = cellules[4].textContent.includes('Actif');

        document.getElementById('formSubtitle').textContent = 'Modification de ' + cellules[0].textContent.trim();
    }

    function nouveauModule() {
        ligneSelectionnee = null;
        document.getElementById('moduleForm').reset();
        document.getElementById('code').value = '';
        document.getElementById('intitule').value = '';
        document.getElementById('formSubtitle').textContent = 'Création d’un nouveau module';
    }

    function enregistrerModule(event) {
        event.preventDefault();

        const code = document.getElementById('code').value.trim();
        const intitule = document.getElementById('intitule').value.trim();
        const semestre = document.getElementById('semestre').value;
        const filiere = document.getElementById('filiere').value;
        const responsable = document.getElementById('responsable').value;
        const actif = document.getElementById('actif').checked;

        if (!code || !intitule) {
            alert('Veuillez remplir le code et l’intitulé du module.');
            return;
        }

        if (ligneSelectionnee) {
            const cellules = ligneSelectionnee.querySelectorAll('td');
            cellules[0].textContent = code;
            cellules[1].querySelector('strong').textContent = intitule;
            cellules[1].querySelector('p').textContent = filiere;
            cellules[2].textContent = responsable;
            cellules[3].innerHTML = '<span class="bg-gray-100 rounded px-2 py-1 text-xs">' + semestre + '</span>';
            cellules[4].innerHTML = actif
                ? '<span class="bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs">● Actif</span>'
                : '<span class="bg-gray-100 text-gray-600 rounded-full px-3 py-1 text-xs">Archivé</span>';
        } else {
            const ligne = document.createElement('tr');
            ligne.className = 'module-row hover:bg-blue-50 cursor-pointer';
            ligne.onclick = function () { selectionner(this); };

            ligne.innerHTML = `
                <td class="px-5 py-4 font-mono text-gray-500"></td>
                <td class="px-5 py-4"><strong></strong><p class="text-xs text-gray-500"></p></td>
                <td class="px-5 py-4"></td>
                <td class="px-5 py-4"><span class="bg-gray-100 rounded px-2 py-1 text-xs"></span></td>
                <td class="px-5 py-4"></td>
                <td class="px-5 py-4 text-right"><button type="button" class="text-gray-500 hover:text-primary"><span class="material-symbols-outlined">edit</span></button></td>
            `;

            const cellules = ligne.querySelectorAll('td');
            cellules[0].textContent = code;
            cellules[1].querySelector('strong').textContent = intitule;
            cellules[1].querySelector('p').textContent = filiere;
            cellules[2].textContent = responsable;
            cellules[3].querySelector('span').textContent = semestre;
            cellules[4].innerHTML = actif
                ? '<span class="bg-green-50 text-green-700 rounded-full px-3 py-1 text-xs">● Actif</span>'
                : '<span class="bg-gray-100 text-gray-600 rounded-full px-3 py-1 text-xs">Archivé</span>';

            document.getElementById('modulesTable').appendChild(ligne);
        }

        alert('Module enregistré dans cette page.');
        nouveauModule();
    }

    document.getElementById('recherche').addEventListener('input', function () {
        const recherche = this.value.toLowerCase();

        document.querySelectorAll('.module-row').forEach(ligne => {
            ligne.style.display = ligne.textContent.toLowerCase().includes(recherche) ? '' : 'none';
        });
    });
</script>

</body>
</html>