
<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>EduSecure - Tableau de bord</title>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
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
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .icon-filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background-light font-display text-[#0d121b] overflow-hidden">

<div class="flex h-screen w-full">

    <!-- BARRE LATÉRALE -->
    <aside class="hidden md:flex flex-col w-64 h-full bg-white border-r border-[#e7ebf3] p-4 justify-between">

        <div class="flex flex-col gap-6">

            <!-- LOGO -->
            <div class="flex items-center gap-3 px-2">
                <div class="flex items-center justify-center size-10 rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined icon-filled">security</span>
                </div>

                <div>
                    <h1 class="text-lg font-bold leading-none">EduSecure</h1>
                    <p class="text-[#4c669a] text-xs mt-1">Admin Panel</p>
                </div>
            </div>

            <!-- NAVIGATION -->
            <nav class="flex flex-col gap-2">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined icon-filled">dashboard</span>
                    <p class="text-sm font-medium">Tableau de Bord</p>
                </a>

                <a href="{{ url('/scanner-upload') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">document_scanner</span>
                    <p class="text-sm font-medium">Scanner / Upload</p>
                </a>

                <a href="{{ url('/feuilles-notes') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">description</span>
                    <p class="text-sm font-medium">Feuilles de Notes</p>
                </a>

                <a href="{{ url('/archives') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <p class="text-sm font-medium">Archives</p>
                </a>

                <a href="{{ url('/parametres') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-[#4c669a] hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined">settings</span>
                    <p class="text-sm font-medium">Paramètres</p>
                </a>

            </nav>
        </div>

        <!-- STOCKAGE ET DÉCONNEXION -->
        <div class="flex flex-col gap-2">

            <div class="p-4 rounded-xl bg-gradient-to-br from-primary to-blue-600 text-white shadow-lg">
                <div class="flex items-start justify-between mb-2">
                    <span class="material-symbols-outlined">cloud_upload</span>
                </div>

                <p class="text-sm font-semibold mb-1">Stockage Sécurisé</p>

                <div class="w-full bg-white/20 rounded-full h-1.5 mb-2">
                    <div class="bg-white h-1.5 rounded-full w-[75%]"></div>
                </div>

                <p class="text-xs text-white/80">7.5 GB / 10 GB utilisés</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-3 rounded-lg text-red-600 hover:bg-red-50 mt-2">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-sm font-medium">Déconnexion</span>
                </button>
            </form>

        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex flex-col flex-1 h-full overflow-hidden relative">

        <!-- EN-TÊTE -->
        <header class="flex items-center justify-between border-b border-[#e7ebf3] bg-white px-6 py-4 z-10">

            <div class="flex items-center gap-4">
                <h2 class="text-[#0d121b] text-xl font-bold hidden sm:block">
                    Aperçu Général
                </h2>
            </div>

            <div class="flex items-center gap-4 sm:gap-8">

                <!-- RECHERCHE -->
                <label class="hidden md:flex flex-col min-w-40 h-10 max-w-64">
                    <div class="flex w-full h-full items-stretch rounded-lg">
                        <div class="text-[#4c669a] flex bg-[#f8f9fc] items-center justify-center pl-4 rounded-l-lg">
                            <span class="material-symbols-outlined text-[20px]">search</span>
                        </div>

                        <input
                            class="form-input w-full min-w-0 rounded-lg rounded-l-none border-none bg-[#f8f9fc] text-sm focus:ring-0"
                            placeholder="Rechercher un étudiant, module..."
                        />
                    </div>
                </label>

                <!-- NOTIFICATIONS -->
                <button class="relative size-10 flex items-center justify-center rounded-full hover:bg-[#f8f9fc]">
                    <span class="material-symbols-outlined text-[24px]">notifications</span>
                    <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full"></span>
                </button>

                <div class="h-8 w-px bg-[#e7ebf3]"></div>

                <!-- UTILISATEUR CONNECTÉ -->
                <div class="flex items-center gap-3">
                    <div class="size-9 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="hidden lg:flex flex-col">
                        <p class="text-sm font-bold">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-[#4c669a] mt-1">
                            {{ auth()->user()->fonction ?? 'Administrateur' }}
                        </p>
                    </div>
                </div>

            </div>
        </header>

        <!-- CORPS DU TABLEAU DE BORD -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 space-y-8">

            <!-- BIENVENUE -->
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight">
                    Bonjour, {{ auth()->user()->name }}
                </h1>

                <p class="text-[#4c669a] mt-1">
                    Voici ce qui se passe dans votre département aujourd'hui.
                </p>
            </div>

            <!-- STATISTIQUES -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <!-- FEUILLES SCANNÉES -->
                <div class="flex flex-col gap-4 rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-blue-50 rounded-lg text-primary">
                            <span class="material-symbols-outlined icon-filled">description</span>
                        </div>

                        <span class="text-xs font-medium px-2 py-1 bg-green-50 text-green-700 rounded-full">
                            +5%
                        </span>
                    </div>

                    <div>
                        <p class="text-[#4c669a] text-sm font-medium">Feuilles Scannées</p>
                        <p class="text-2xl font-bold mt-1">1,240</p>
                    </div>
                </div>

                <!-- MODULES -->
                <div class="flex flex-col gap-4 rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-purple-50 rounded-lg text-purple-600">
                            <span class="material-symbols-outlined icon-filled">view_module</span>
                        </div>
                    </div>

                    <div>
                        <p class="text-[#4c669a] text-sm font-medium">Modules Actifs</p>
                        <p class="text-2xl font-bold mt-1">12</p>
                    </div>
                </div>

                <!-- VALIDATIONS -->
                <div class="flex flex-col gap-4 rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-orange-50 rounded-lg text-orange-600">
                            <span class="material-symbols-outlined icon-filled">pending_actions</span>
                        </div>

                        <span class="text-xs font-medium px-2 py-1 bg-orange-50 text-orange-700 rounded-full">
                            3 en attente
                        </span>
                    </div>

                    <div>
                        <p class="text-[#4c669a] text-sm font-medium">Validations Requises</p>
                        <p class="text-2xl font-bold mt-1">3</p>
                    </div>
                </div>

                <!-- ALERTES -->
                <div class="flex flex-col gap-4 rounded-xl p-5 bg-white border border-[#e7ebf3] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-red-50 rounded-lg text-red-600">
                            <span class="material-symbols-outlined icon-filled">warning</span>
                        </div>

                        <span class="size-2 rounded-full bg-red-500"></span>
                    </div>

                    <div>
                        <p class="text-[#4c669a] text-sm font-medium">Alertes Système</p>
                        <p class="text-2xl font-bold mt-1">2</p>
                    </div>
                </div>

            </div>

            <!-- ACTIVITÉS ET ACTIONS -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                <!-- COLONNE GAUCHE -->
                <div class="xl:col-span-2 space-y-8">

                    <!-- ACTIVITÉS RÉCENTES -->
                    <div class="flex flex-col gap-4 bg-white rounded-xl border border-[#e7ebf3] shadow-sm overflow-hidden">

                        <div class="flex items-center justify-between p-5 border-b border-[#e7ebf3]">
                            <h3 class="text-lg font-bold">Activités Récentes</h3>
                            <a href="{{ url('/archives') }}" class="text-sm font-medium text-primary">
                                Tout voir
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">

                                <thead>
                                    <tr class="bg-[#f8f9fc] text-[#4c669a] text-xs uppercase">
                                        <th class="px-6 py-4 font-medium">Module</th>
                                        <th class="px-6 py-4 font-medium">Professeur</th>
                                        <th class="px-6 py-4 font-medium">Date</th>
                                        <th class="px-6 py-4 font-medium">Statut</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#e7ebf3]">

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-8 rounded bg-blue-100 flex items-center justify-center text-primary font-bold text-xs">
                                                    CS
                                                </div>
                                                <span class="text-sm font-medium">Computer Science 101</span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            Dr. Sarah Connor
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            12 Oct, 10:23
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Sécurisé
                                            </span>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-8 rounded bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-xs">
                                                    MA
                                                </div>
                                                <span class="text-sm font-medium">Mathématiques Avancées</span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            Pr. John Doe
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            12 Oct, 09:45
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Traitement
                                            </span>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-8 rounded bg-pink-100 flex items-center justify-center text-pink-600 font-bold text-xs">
                                                    PH
                                                </div>
                                                <span class="text-sm font-medium">Physique Quantique</span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            Dr. Albert E.
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#4c669a]">
                                            11 Oct, 16:30
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Erreur
                                            </span>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- GRAPHIQUE -->
                    <div class="flex flex-col gap-4 bg-white rounded-xl border border-[#e7ebf3] shadow-sm p-6">

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold">Répartition des Moyennes</h3>

                            <select class="bg-[#f8f9fc] border-none rounded-lg text-xs font-medium px-3 py-1.5">
                                <option>Ce Semestre</option>
                                <option>Année Dernière</option>
                            </select>
                        </div>

                        <div class="relative w-full h-48 flex items-end justify-between gap-2 px-2">

                            <div class="absolute inset-0 flex flex-col justify-between">
                                <div class="w-full h-px bg-gray-100"></div>
                                <div class="w-full h-px bg-gray-100"></div>
                                <div class="w-full h-px bg-gray-100"></div>
                                <div class="w-full h-px bg-gray-100"></div>
                                <div class="w-full h-px bg-gray-100"></div>
                            </div>

                            <div class="relative z-10 w-full bg-primary/20 rounded-t-sm" style="height: 40%;"></div>
                            <div class="relative z-10 w-full bg-primary/40 rounded-t-sm" style="height: 65%;"></div>
                            <div class="relative z-10 w-full bg-primary rounded-t-sm" style="height: 85%;"></div>
                            <div class="relative z-10 w-full bg-primary/60 rounded-t-sm" style="height: 55%;"></div>
                            <div class="relative z-10 w-full bg-primary/20 rounded-t-sm" style="height: 25%;"></div>

                        </div>

                        <div class="flex justify-between px-2 text-xs text-[#4c669a] font-medium mt-2">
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

                    <!-- ACTIONS RAPIDES -->
                    <div class="flex flex-col gap-4">

                        <h3 class="text-lg font-bold px-1">Actions Rapides</h3>

                        <div class="grid grid-cols-1 gap-3">

                            <a href="{{ url('/scanner-upload') }}"
                               class="flex items-center p-4 bg-primary text-white rounded-xl shadow-lg hover:bg-blue-700 transition-all">

                                <div class="bg-white/20 p-3 rounded-lg mr-4">
                                    <span class="material-symbols-outlined text-[24px]">add_a_photo</span>
                                </div>

                                <div>
                                    <p class="font-bold text-lg">Nouveau Scan</p>
                                    <p class="text-blue-100 text-xs mt-0.5">Démarrer numérisation</p>
                                </div>

                                <span class="material-symbols-outlined ml-auto">arrow_forward</span>
                            </a>

                            <a href="{{ url('/importation') }}"
                               class="flex items-center p-4 bg-white border border-[#e7ebf3] rounded-xl hover:border-primary/50 transition-all">

                                <div class="bg-blue-50 text-primary p-3 rounded-lg mr-4">
                                    <span class="material-symbols-outlined text-[24px]">upload_file</span>
                                </div>

                                <div>
                                    <p class="font-bold text-base">Upload PDF</p>
                                    <p class="text-[#4c669a] text-xs mt-0.5">Importer fichier existant</p>
                                </div>
                            </a>

                            <a href="{{ url('/feuilles-notes') }}"
                               class="flex items-center p-4 bg-white border border-[#e7ebf3] rounded-xl hover:border-primary/50 transition-all">

                                <div class="bg-purple-50 text-purple-600 p-3 rounded-lg mr-4">
                                    <span class="material-symbols-outlined text-[24px]">assessment</span>
                                </div>

                                <div>
                                    <p class="font-bold text-base">Générer Rapport</p>
                                    <p class="text-[#4c669a] text-xs mt-0.5">Statistiques globales</p>
                                </div>
                            </a>

                        </div>
                    </div>

                    <!-- ALERTES -->
                    <div class="bg-white rounded-xl border border-[#e7ebf3] shadow-sm p-5">

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-orange-500">notifications_active</span>
                                Alertes Récentes
                            </h3>

                            <span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-bold">
                                2
                            </span>
                        </div>

                        <div class="space-y-3">

                            <div class="flex gap-3 items-start p-3 rounded-lg bg-orange-50 border border-orange-100">
                                <span class="material-symbols-outlined text-orange-600">warning</span>

                                <div>
                                    <p class="text-sm font-semibold">Moyenne Critique</p>
                                    <p class="text-xs text-[#4c669a] mt-1">
                                        Module "Chimie Org." : La moyenne est inférieure à 8/20.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-3 items-start p-3 rounded-lg bg-red-50 border border-red-100">
                                <span class="material-symbols-outlined text-red-600">error</span>

                                <div>
                                    <p class="text-sm font-semibold">Fichier Corrompu</p>
                                    <p class="text-xs text-[#4c669a] mt-1">
                                        Scan #4024 illisible. Veuillez re-scanner.
                                    </p>

                                    <a href="{{ url('/archives') }}"
                                       class="text-xs font-bold text-red-600 mt-2 hover:underline">
                                        Voir détails
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- SÉCURITÉ -->
                    <div class="relative rounded-xl overflow-hidden h-40 bg-gradient-to-br from-blue-900 to-primary">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 text-white">
                            <p class="font-bold text-lg">Sécurité Renforcée</p>
                            <p class="text-xs text-gray-300 w-4/5">
                                Tous les documents sont chiffrés de bout en bout.
                            </p>
                        </div>

                        <div class="absolute top-3 right-3 bg-white/20 p-1.5 rounded-lg text-white">
                            <span class="material-symbols-outlined text-[18px]">lock</span>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
