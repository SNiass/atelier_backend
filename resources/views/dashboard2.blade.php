<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSecure - Tableau de Bord 2</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                        display: ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Lexend', sans-serif; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .icon-filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background-light text-[#0d121b] overflow-hidden">

<div class="flex h-screen w-full">

    <!-- MENU LATERAL -->
    <aside class="hidden md:flex flex-col w-64 h-full bg-white border-r border-[#e7ebf3] p-4 justify-between">

        <div class="flex flex-col gap-6">

            <div class="flex items-center gap-3 px-2">
                <div class="flex items-center justify-center size-10 rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined icon-filled">security</span>
                </div>
                <div>
                    <h1 class="text-lg font-bold">EduSecure</h1>
                    <p class="text-[#4c669a] text-xs">Admin Panel</p>
                </div>
            </div>

            <nav class="flex flex-col gap-2">

                <a href="{{ url('/') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">dashboard</span>
                    <p class="text-sm font-medium">Tableau de Bord 1</p>
                </a>

                <a href="{{ url('/dashboard-2') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined icon-filled">dashboard</span>
                    <p class="text-sm font-medium">Tableau de Bord 2</p>
                </a>

                <a href="{{ url('/importation') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">document_scanner</span>
                    <p class="text-sm font-medium">Scanner / Upload</p>
                </a>

                <a href="{{ url('/validation') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">description</span>
                    <p class="text-sm font-medium">Feuilles de Notes</p>
                </a>

                <a href="{{ url('/exportation') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <p class="text-sm font-medium">Archives</p>
                </a>

                <a href="{{ url('/profils') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">settings</span>
                    <p class="text-sm font-medium">Paramètres et Profils</p>
                </a>

            </nav>
        </div>

        <div class="flex flex-col gap-2">

            <div class="p-4 rounded-xl bg-gradient-to-br from-primary to-blue-600 text-white shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <span class="material-symbols-outlined">cloud_upload</span>
                    <span class="text-xs">75%</span>
                </div>
                <p class="text-sm font-semibold mb-2">Stockage Sécurisé</p>
                <div class="w-full bg-white/20 rounded-full h-1.5 mb-2">
                    <div class="bg-white h-1.5 rounded-full w-3/4"></div>
                </div>
                <p class="text-xs text-white/80">7.5 GB / 10 GB utilisés</p>
            </div>

            <a href="{{ url('/') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-red-600 hover:bg-red-50 mt-2">
                <span class="material-symbols-outlined">logout</span>
                <p class="text-sm font-medium">Déconnexion</p>
            </a>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex flex-col flex-1 h-full overflow-hidden">

        <!-- ENTETE -->
        <header class="flex items-center justify-between border-b border-[#e7ebf3] bg-white px-6 py-4">

            <h2 class="text-xl font-bold hidden sm:block">Aperçu Général</h2>

            <div class="flex items-center gap-4 sm:gap-8">

                <label class="hidden md:flex items-center rounded-lg bg-[#f8f9fc] h-10">
                    <span class="material-symbols-outlined text-[#4c669a] px-3">search</span>
                    <input type="text"
                           placeholder="Rechercher un étudiant, module..."
                           class="bg-transparent border-none focus:ring-0 text-sm">
                </label>

                <button class="relative flex size-10 items-center justify-center rounded-full hover:bg-gray-100">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full"></span>
                </button>

                <div class="flex items-center gap-3">
                    <div class="size-9 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold">
                        PM
                    </div>
                    <div class="hidden lg:block">
                        <p class="text-sm font-bold">Prof. Martin</p>
                        <p class="text-xs text-[#4c669a]">Chef de Département</p>
                    </div>
                </div>

            </div>
        </header>

        <!-- NAVIGATION HORIZONTALE -->
        <nav class="bg-white border-b border-[#e7ebf3] px-6 overflow-x-auto shadow-sm">
            <ul class="flex items-center gap-6 md:gap-8 h-12 min-w-max">

                <li>
                    <a href="{{ url('/dashboard-2') }}"
                       class="flex items-center gap-2 h-12 text-sm font-bold text-primary border-b-2 border-primary">
                        <span class="material-symbols-outlined">dashboard</span>
                        Tableau de Bord
                    </a>
                </li>

                <li>
                    <a href="{{ url('/modules') }}"
                       class="flex items-center gap-2 h-12 text-sm font-medium text-[#4c669a] hover:text-primary">
                        <span class="material-symbols-outlined">view_module</span>
                        Gestion des Modules et Filières
                    </a>
                </li>

                <li>
                    <a href="{{ url('/importation') }}"
                       class="flex items-center gap-2 h-12 text-sm font-medium text-[#4c669a] hover:text-primary">
                        <span class="material-symbols-outlined">document_scanner</span>
                        Importation et Numérisation des Notes
                    </a>
                </li>

                <li>
                    <a href="{{ url('/validation') }}"
                       class="flex items-center gap-2 h-12 text-sm font-medium text-[#4c669a] hover:text-primary">
                        <span class="material-symbols-outlined">fact_check</span>
                        Consultation et Validation des Notes
                    </a>
                </li>

                <li>
                    <a href="{{ url('/exportation') }}"
                       class="flex items-center gap-2 h-12 text-sm font-medium text-[#4c669a] hover:text-primary">
                        <span class="material-symbols-outlined">file_download</span>
                        Exportation des Données
                    </a>
                </li>

            </ul>
        </nav>

        <!-- ZONE DE CONTENU -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 space-y-8">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Bonjour, Prof. Martin</h1>
                <p class="text-[#4c669a] mt-1">Voici ce qui se passe dans votre département aujourd'hui.</p>
            </div>

            <!-- CARTES STATISTIQUES -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-blue-50 rounded-lg text-primary">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <span class="text-xs px-2 py-1 bg-green-50 text-green-700 rounded-full">+5%</span>
                    </div>
                    <p class="text-[#4c669a] text-sm mt-4">Feuilles Scannées</p>
                    <p class="text-2xl font-bold mt-1">1,240</p>
                </div>

                <div class="rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="p-2 bg-purple-50 rounded-lg text-purple-600 w-fit">
                        <span class="material-symbols-outlined">view_module</span>
                    </div>
                    <p class="text-[#4c669a] text-sm mt-4">Modules Actifs</p>
                    <p class="text-2xl font-bold mt-1">12</p>
                </div>

                <div class="rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="p-2 bg-orange-50 rounded-lg text-orange-600 w-fit">
                        <span class="material-symbols-outlined">pending_actions</span>
                    </div>
                    <p class="text-[#4c669a] text-sm mt-4">Validations Requises</p>
                    <p class="text-2xl font-bold mt-1">3</p>
                    <span class="text-xs text-orange-700">3 en attente</span>
                </div>

                <div class="rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="p-2 bg-red-50 rounded-lg text-red-600 w-fit">
                        <span class="material-symbols-outlined">warning</span>
                    </div>
                    <p class="text-[#4c669a] text-sm mt-4">Alertes Système</p>
                    <p class="text-2xl font-bold mt-1">2</p>
                </div>

            </div>

            <!-- ACTIVITES ET ACTIONS -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                <div class="xl:col-span-2 space-y-8">

                    <!-- ACTIVITES RECENTES -->
                    <div class="bg-white rounded-xl border border-[#e7ebf3] shadow-sm overflow-hidden">
                        <div class="flex items-center justify-between p-5 border-b border-[#e7ebf3]">
                            <h3 class="text-lg font-bold">Activités Récentes</h3>
                            <a href="{{ url('/validation') }}" class="text-sm font-medium text-primary">Tout voir</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-[#f8f9fc] text-[#4c669a] text-xs uppercase">
                                        <th class="px-6 py-4">Module</th>
                                        <th class="px-6 py-4">Professeur</th>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4">Statut</th>
                                        <th class="px-6 py-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#e7ebf3]">

                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium">Computer Science 101</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">Dr. Sarah Connor</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">12 Oct, 10:23</td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full">Sécurisé</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ url('/validation') }}" class="text-primary">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium">Mathématiques Avancées</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">Pr. John Doe</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">12 Oct, 09:45</td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Traitement</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ url('/validation') }}" class="text-primary">
                                                <span class="material-symbols-outlined">more_vert</span>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium">Physique Quantique</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">Dr. Albert E.</td>
                                        <td class="px-6 py-4 text-sm text-[#4c669a]">11 Oct, 16:30</td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full">Erreur</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ url('/importation') }}" class="text-primary">
                                                <span class="material-symbols-outlined">replay</span>
                                            </a>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- REPARTITION DES MOYENNES -->
                    <div class="bg-white rounded-xl border border-[#e7ebf3] shadow-sm p-6">

                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold">Répartition des Moyennes</h3>
                            <select class="bg-[#f8f9fc] border-none rounded-lg text-xs px-3 py-2">
                                <option>Ce Semestre</option>
                                <option>Année Dernière</option>
                            </select>
                        </div>

                        <div class="relative h-48 flex items-end justify-between gap-3 px-2">

                            <div class="w-full bg-primary/20 rounded-t-sm" style="height:40%"></div>
                            <div class="w-full bg-primary/40 rounded-t-sm" style="height:65%"></div>
                            <div class="w-full bg-primary rounded-t-sm" style="height:85%"></div>
                            <div class="w-full bg-primary/60 rounded-t-sm" style="height:55%"></div>
                            <div class="w-full bg-primary/20 rounded-t-sm" style="height:25%"></div>

                        </div>

                        <div class="flex justify-between px-2 text-xs text-[#4c669a] mt-3">
                            <span>10-12</span>
                            <span>12-14</span>
                            <span>14-16</span>
                            <span>16-18</span>
                            <span>18-20</span>
                        </div>
                    </div>

                </div>

                <!-- COLONNE DROITE -->
                <div class="space-y-8">

                    <div class="flex flex-col gap-4">
                        <h3 class="text-lg font-bold px-1">Actions Rapides</h3>

                        <div class="grid grid-cols-1 gap-3">

                            <a href="{{ url('/importation') }}"
                               class="flex items-center p-4 bg-primary text-white rounded-xl shadow-lg hover:bg-blue-700 transition">
                                <span class="material-symbols-outlined text-3xl mr-4">add_a_photo</span>
                                <div>
                                    <p class="font-bold text-lg">Nouveau Scan</p>
                                    <p class="text-blue-100 text-xs">Démarrer numérisation</p>
                                </div>
                                <span class="material-symbols-outlined ml-auto">arrow_forward</span>
                            </a>

                            <a href="{{ url('/importation') }}"
                               class="flex items-center p-4 bg-white border border-[#e7ebf3] rounded-xl hover:border-primary">
                                <span class="material-symbols-outlined text-primary text-3xl mr-4">upload_file</span>
                                <div>
                                    <p class="font-bold">Upload PDF</p>
                                    <p class="text-[#4c669a] text-xs">Importer fichier existant</p>
                                </div>
                            </a>

                            <a href="{{ url('/exportation') }}"
                               class="flex items-center p-4 bg-white border border-[#e7ebf3] rounded-xl hover:border-primary">
                                <span class="material-symbols-outlined text-purple-600 text-3xl mr-4">assessment</span>
                                <div>
                                    <p class="font-bold">Générer Rapport</p>
                                    <p class="text-[#4c669a] text-xs">Statistiques globales</p>
                                </div>
                            </a>

                        </div>
                    </div>

                    <!-- ALERTES -->
                    <div class="bg-white rounded-xl border border-[#e7ebf3] shadow-sm p-5">

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-orange-500">notifications_active</span>
                                Alertes Récentes
                            </h3>
                            <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full">2</span>
                        </div>

                        <div class="space-y-3">

                            <div class="p-3 rounded-lg bg-orange-50 border border-orange-100">
                                <p class="text-sm font-semibold">Moyenne Critique</p>
                                <p class="text-xs text-[#4c669a] mt-1">
                                    Module "Chimie Org." : La moyenne est inférieure à 8/20.
                                </p>
                            </div>

                            <div class="p-3 rounded-lg bg-red-50 border border-red-100">
                                <p class="text-sm font-semibold">Fichier Corrompu</p>
                                <p class="text-xs text-[#4c669a] mt-1">
                                    Scan #4024 illisible. Veuillez re-scanner.
                                </p>
                                <a href="{{ url('/importation') }}" class="text-xs font-bold text-red-600 mt-2 inline-block">
                                    Voir détails
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- SECURITE -->
                    <div class="relative rounded-xl overflow-hidden h-40 bg-gradient-to-br from-blue-900 to-primary flex items-end p-5 text-white">
                        <div>
                            <p class="font-bold text-lg">Sécurité Renforcée</p>
                            <p class="text-xs text-blue-100">
                                Tous les documents sont chiffrés de bout en bout.
                            </p>
                        </div>
                        <span class="material-symbols-outlined absolute top-3 right-3">lock</span>
                    </div>

                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>