<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportation des Données - GradeSecure</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Noto+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622"
                    },
                    fontFamily: {
                        display: ["Lexend", "Noto Sans", "sans-serif"]
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        "2xl": "1rem",
                        full: "9999px"
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: Lexend, sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-background-light text-[#0d121b] font-display overflow-hidden">

<div class="flex h-screen w-full flex-col">

    <!-- BARRE DE NAVIGATION -->
    <header class="flex-none flex items-center justify-between border-b border-[#e7ebf3] bg-white px-4 sm:px-10 py-3 z-20 shadow-sm">

        <div class="flex items-center gap-8">
            <div class="flex items-center gap-4">
                <div class="size-8 text-primary">
                    <span class="material-symbols-outlined text-3xl">shield_person</span>
                </div>
                <h2 class="text-lg font-bold">GradeSecure</h2>
            </div>

            <nav class="hidden md:flex items-center gap-9">
                <a href="{{ url('/') }}" class="text-sm font-medium hover:text-primary">Tableau de bord</a>
                <a href="{{ url('/modules') }}" class="text-sm font-medium hover:text-primary">Scolarité</a>
                <a href="{{ url('/validation') }}" class="text-sm font-medium hover:text-primary">Examens</a>
                <a href="{{ url('/exportation') }}" class="text-primary text-sm font-bold">Rapports</a>
            </nav>
        </div>

        <div class="flex items-center gap-4">
            <label class="hidden sm:flex items-center rounded-lg bg-[#e7ebf3] h-10">
                <span class="material-symbols-outlined px-3">search</span>
                <input type="text" placeholder="Rechercher..."
                    class="bg-transparent border-none focus:ring-0 text-sm">
            </label>

            <button class="flex items-center justify-center rounded-full size-10 bg-[#e7ebf3]">
                <span class="material-symbols-outlined">notifications</span>
            </button>

            <div class="size-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                GS
            </div>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">

        <!-- MENU LATERAL -->
        <aside class="hidden lg:flex flex-col w-64 bg-white border-r border-[#e7ebf3] p-4 justify-between">

            <div class="flex flex-col gap-2">

                <a href="{{ url('/') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[#4c669a]">home</span>
                    <p class="text-sm font-medium">Accueil</p>
                </a>

                <a href="{{ url('/profils') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[#4c669a]">school</span>
                    <p class="text-sm font-medium">Étudiants</p>
                </a>

                <a href="{{ url('/validation') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[#4c669a]">check_circle</span>
                    <p class="text-sm font-medium">Notes</p>
                </a>

                <a href="{{ url('/modules') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[#4c669a]">gavel</span>
                    <p class="text-sm font-medium">Jurys et Modules</p>
                </a>

                <a href="{{ url('/exportation') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined">assessment</span>
                    <p class="text-sm font-bold">Rapports</p>
                </a>

            </div>

            <div class="flex flex-col gap-2">

                <a href="{{ url('/profils') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
                    <span class="material-symbols-outlined text-[#4c669a]">settings</span>
                    <p class="text-sm font-medium">Paramètres</p>
                </a>

                <div class="h-px bg-[#e7ebf3] my-2"></div>

                <a href="{{ url('/') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-50 text-red-500">
                    <span class="material-symbols-outlined">logout</span>
                    <p class="text-sm font-medium">Déconnexion</p>
                </a>

            </div>
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-1 flex flex-col overflow-y-auto bg-background-light p-4 md:p-8">

            <!-- FIL D'ARIANE -->
            <nav class="flex flex-wrap gap-2 pb-4 text-sm">
                <a href="{{ url('/') }}" class="text-[#4c669a] hover:text-primary">Accueil</a>
                <span class="text-[#4c669a]">/</span>
                <a href="{{ url('/validation') }}" class="text-[#4c669a] hover:text-primary">Gestion des Notes</a>
                <span class="text-[#4c669a]">/</span>
                <span class="font-medium">Exportation</span>
            </nav>

            <!-- TITRE -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl md:text-4xl font-black mb-2">Exportation des Données</h1>
                    <p class="text-[#4c669a]">
                        Générez et téléchargez les relevés de notes et rapports de jury.
                    </p>
                </div>

                <button type="button" onclick="alert('Historique des exportations')"
                    class="flex items-center gap-2 px-4 py-2 bg-white border border-[#e7ebf3] rounded-lg shadow-sm">
                    <span class="material-symbols-outlined">history</span>
                    <span class="text-sm font-medium">Historique</span>
                </button>
            </div>

            <!-- GRILLE PRINCIPALE -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

                <!-- COLONNE GAUCHE -->
                <div class="xl:col-span-4 flex flex-col gap-6">

                    <div class="bg-white rounded-xl shadow-sm border border-[#e7ebf3] p-6">

                        <h2 class="text-lg font-bold mb-5 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">tune</span>
                            Configuration de l'export
                        </h2>

                        <form id="exportForm" class="flex flex-col gap-6">

                            <!-- TYPE DE DOCUMENT -->
                            <div class="flex flex-col gap-3">
                                <label class="text-sm font-semibold">Type de document</label>

                                <div class="grid grid-cols-2 gap-3">

                                    <label class="cursor-pointer">
                                        <input checked class="peer sr-only" name="docType" type="radio" value="Relevé de Notes">
                                        <div class="flex flex-col items-center p-3 rounded-lg border-2 border-[#e7ebf3] bg-background-light peer-checked:border-primary peer-checked:bg-primary/5">
                                            <span class="material-symbols-outlined text-primary mb-1">description</span>
                                            <span class="text-xs font-medium text-center">Relevé de Notes</span>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" name="docType" type="radio" value="Rapport Jury">
                                        <div class="flex flex-col items-center p-3 rounded-lg border-2 border-[#e7ebf3] bg-background-light peer-checked:border-primary peer-checked:bg-primary/5">
                                            <span class="material-symbols-outlined mb-1">gavel</span>
                                            <span class="text-xs font-medium text-center">Rapport Jury</span>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" name="docType" type="radio" value="Liste Étudiants">
                                        <div class="flex flex-col items-center p-3 rounded-lg border-2 border-[#e7ebf3] bg-background-light peer-checked:border-primary peer-checked:bg-primary/5">
                                            <span class="material-symbols-outlined mb-1">groups</span>
                                            <span class="text-xs font-medium text-center">Liste Étudiants</span>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" name="docType" type="radio" value="Données Brutes">
                                        <div class="flex flex-col items-center p-3 rounded-lg border-2 border-[#e7ebf3] bg-background-light peer-checked:border-primary peer-checked:bg-primary/5">
                                            <span class="material-symbols-outlined mb-1">dataset</span>
                                            <span class="text-xs font-medium text-center">Données Brutes</span>
                                        </div>
                                    </label>

                                </div>
                            </div>

                            <!-- FORMAT -->
                            <div class="flex flex-col gap-3">
                                <label class="text-sm font-semibold">Format de sortie</label>

                                <div class="flex bg-[#e7ebf3] p-1 rounded-lg">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="format" value="PDF" checked class="peer sr-only">
                                        <span class="block text-center py-2 rounded text-sm bg-white text-primary peer-checked:font-bold">PDF</span>
                                    </label>

                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="format" value="Excel" class="peer sr-only">
                                        <span class="block text-center py-2 rounded text-sm text-[#4c669a] peer-checked:bg-white peer-checked:text-primary">Excel (.xlsx)</span>
                                    </label>

                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="format" value="CSV" class="peer sr-only">
                                        <span class="block text-center py-2 rounded text-sm text-[#4c669a] peer-checked:bg-white peer-checked:text-primary">CSV</span>
                                    </label>
                                </div>
                            </div>

                            <!-- FILTRES -->
                            <div class="space-y-4 pt-2 border-t border-[#e7ebf3]">

                                <div>
                                    <label class="block text-sm font-medium text-[#4c669a] mb-1">Promotion</label>
                                    <select id="promotion" class="w-full h-10 px-3 rounded-lg border border-[#e7ebf3] bg-white text-sm">
                                        <option>Licence 3 - Informatique (2023-2024)</option>
                                        <option>Master 1 - Big Data</option>
                                        <option>Licence 2 - Mathématiques</option>
                                    </select>
                                </div>

                                <div class="flex gap-4">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-[#4c669a] mb-1">Semestre</label>
                                        <select id="semestre" class="w-full h-10 px-3 rounded-lg border border-[#e7ebf3] bg-white text-sm">
                                            <option>Semestre 5</option>
                                            <option>Semestre 6</option>
                                            <option>Annuel</option>
                                        </select>
                                    </div>

                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-[#4c669a] mb-1">Session</label>
                                        <select id="session" class="w-full h-10 px-3 rounded-lg border border-[#e7ebf3] bg-white text-sm">
                                            <option>Normale</option>
                                            <option>Rattrapage</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- CHAMPS -->
                            <div class="pt-2 border-t border-[#e7ebf3]">
                                <label class="block text-sm font-semibold mb-3">Champs à inclure</label>

                                <div class="flex flex-col gap-2 max-h-40 overflow-y-auto custom-scrollbar">

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input checked class="rounded text-primary" type="checkbox" value="Matricule et Nom">
                                        Matricule et Nom
                                    </label>

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input checked class="rounded text-primary" type="checkbox" value="Moyenne Générale">
                                        Moyenne Générale
                                    </label>

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input checked class="rounded text-primary" type="checkbox" value="Crédits ECTS">
                                        Crédits ECTS
                                    </label>

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input checked class="rounded text-primary" type="checkbox" value="Décision du Jury">
                                        Décision du Jury
                                    </label>

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input class="rounded text-primary" type="checkbox" value="Détail par UE">
                                        Détail par UE
                                    </label>

                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input class="rounded text-primary" type="checkbox" value="Classement">
                                        Classement
                                    </label>

                                </div>
                            </div>

                        </form>
                    </div>

                    <!-- INFORMATION SECURITE -->
                    <div class="bg-primary/5 rounded-xl border border-primary/20 p-4 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">security</span>
                        <div>
                            <h4 class="text-sm font-bold text-primary">Export Sécurisé</h4>
                            <p class="text-xs text-[#4c669a] mt-1">
                                Ce document contient des données sensibles. Un filigrane numérique sera ajouté automatiquement.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- COLONNE DROITE : APERCU -->
                <div class="xl:col-span-8 flex flex-col gap-4">

                    <div class="flex items-center justify-between px-2">
                        <h2 class="text-lg font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#4c669a]">visibility</span>
                            Aperçu du document
                        </h2>
                        <span class="text-xs font-medium bg-green-100 text-green-700 px-2 py-1 rounded-full">
                            Données à jour
                        </span>
                    </div>

                    <!-- DOCUMENT -->
                    <div class="bg-gray-200 rounded-xl p-4 md:p-8 flex justify-center overflow-auto">

                        <div id="document" class="bg-white text-gray-800 w-full max-w-[700px] min-h-[750px] shadow-2xl p-8 md:p-12 flex flex-col gap-6">

                            <div class="flex justify-between items-start border-b border-gray-200 pb-6">

                                <div class="flex items-center gap-3">
                                    <div class="size-10 bg-primary/10 rounded flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined">school</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg uppercase">Université des Sciences</h3>
                                        <p class="text-xs text-gray-500">Département d'Informatique</p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-400">Généré le : 12 Oct 2023</p>
                                    <h4 class="font-bold text-gray-800 mt-1">RELEVÉ DE NOTES</h4>
                                    <p class="text-sm text-primary font-medium">Session Normale - S5</p>
                                </div>
                            </div>

                            <div class="flex-1 flex flex-col gap-4">

                                <div class="bg-gray-50 p-3 rounded border border-gray-100">
                                    <p class="text-xs text-gray-500 uppercase font-bold mb-1">Étudiant</p>
                                    <div class="flex justify-between items-end">
                                        <p class="text-sm font-semibold text-gray-900">Jean DUPONT</p>
                                        <p class="text-xs text-gray-600">
                                            Matricule : <span class="font-mono">2023-CS-482</span>
                                        </p>
                                    </div>
                                </div>

                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-gray-300">
                                            <th class="py-2 text-xs font-bold text-gray-500 uppercase">Code</th>
                                            <th class="py-2 text-xs font-bold text-gray-500 uppercase">Matière</th>
                                            <th class="py-2 text-xs font-bold text-gray-500 uppercase text-right">Coeff.</th>
                                            <th class="py-2 text-xs font-bold text-gray-500 uppercase text-right">Note</th>
                                        </tr>
                                    </thead>

                                    <tbody class="text-sm text-gray-700">
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-mono text-xs">INF301</td>
                                            <td class="py-3">Algorithmique Avancée</td>
                                            <td class="py-3 text-right">4</td>
                                            <td class="py-3 text-right font-medium text-green-600">14.50</td>
                                        </tr>

                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-mono text-xs">INF302</td>
                                            <td class="py-3">Bases de Données Relationnelles</td>
                                            <td class="py-3 text-right">4</td>
                                            <td class="py-3 text-right font-medium text-green-600">16.00</td>
                                        </tr>

                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-mono text-xs">MAT205</td>
                                            <td class="py-3">Probabilités et Statistiques</td>
                                            <td class="py-3 text-right">3</td>
                                            <td class="py-3 text-right font-medium text-orange-500">10.25</td>
                                        </tr>

                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-mono text-xs">ANG101</td>
                                            <td class="py-3">Anglais Technique</td>
                                            <td class="py-3 text-right">2</td>
                                            <td class="py-3 text-right font-medium text-green-600">15.00</td>
                                        </tr>

                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-mono text-xs">PROJ30</td>
                                            <td class="py-3">Projet Tutoré</td>
                                            <td class="py-3 text-right">5</td>
                                            <td class="py-3 text-right font-medium text-green-600">17.50</td>
                                        </tr>
                                    </tbody>

                                    <tfoot>
                                        <tr class="bg-gray-50">
                                            <td class="py-3 pl-3 text-xs font-bold uppercase text-gray-600" colspan="2">
                                                Moyenne Générale
                                            </td>
                                            <td class="py-3 pr-3 text-right font-bold text-gray-900 text-lg" colspan="2">
                                                14.78 / 20
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="mt-auto border-t border-gray-200 pt-6 flex justify-between items-end">
                                    <div class="text-center">
                                        <div class="h-12"></div>
                                        <p class="text-xs font-medium text-gray-500 border-t border-gray-300 px-4 pt-1">
                                            Le Chef de Département
                                        </p>
                                    </div>

                                    <div class="text-right max-w-[200px]">
                                        <p class="text-xs text-gray-400 italic">
                                            Document généré automatiquement par GradeSecure. Tout changement manuel invalide ce document.
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- BARRE DES ACTIONS -->
                    <div class="bg-white rounded-xl shadow-sm border border-[#e7ebf3] p-4 flex flex-col sm:flex-row items-center justify-between gap-4">

                        <div class="flex items-center gap-3 w-full sm:w-auto">

                            <button type="button" onclick="alert('La sauvegarde du modèle sera configurée ensuite.')"
                                class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#e7ebf3] font-medium hover:bg-gray-50">
                                <span class="material-symbols-outlined">save</span>
                                Sauvegarder modèle
                            </button>

                            <button type="button" onclick="window.print()"
                                class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#e7ebf3] font-medium hover:bg-gray-50">
                                <span class="material-symbols-outlined">print</span>
                                Imprimer
                            </button>

                        </div>

                        <button type="button" onclick="exporterDocument()"
                            class="w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-3 rounded-lg bg-primary text-white font-bold hover:bg-blue-700 shadow-md transition-all">
                            <span class="material-symbols-outlined">download</span>
                            Exporter le fichier
                        </button>

                    </div>

                </div>
            </div>
        </main>
    </div>
</div>

<script>
    function exporterDocument() {
        const format = document.querySelector('input[name="format"]:checked').value;
        const type = document.querySelector('input[name="docType"]:checked').value;

        if (format === 'PDF') {
            window.print();
        } else {
            alert("Le téléchargement " + format + " sera connecté aux données Laravel dans la prochaine étape.");
        }
    }
</script>

<style>
    @media print {
        body { background: white !important; overflow: visible !important; }
        aside, header, nav, button { display: none !important; }
        #document {
            width: 100% !important;
            max-width: none !important;
            box-shadow: none !important;
            margin: 0 !important;
        }
    }
</style>

</body>
</html>