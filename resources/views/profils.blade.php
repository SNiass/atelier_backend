<!DOCTYPE html>
<html class="light" lang="fr">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>GradeScanner Pro - Gestion de Profil</title>

<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Noto+Sans:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<script>
tailwind.config = {
darkMode: "class",
theme: {
extend: {
colors: {
primary: "#135bec",
"background-light": "#f8f9fc",
"background-dark": "#101622"
},
fontFamily: {
display: ["Lexend", "Noto Sans", "sans-serif"],
body: ["Noto Sans", "sans-serif"]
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
.material-symbols-outlined.fill {
font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
</style>
</head>

<body class="bg-background-light text-[#0d121b]">

<div class="relative flex min-h-screen w-full flex-col">

<!-- NAVIGATION SUPERIEURE -->
<header class="flex items-center justify-between border-b border-[#e7ebf3] bg-white px-6 py-3 z-20">
<div class="flex items-center gap-3">
<div class="size-8 text-primary">
<svg viewBox="0 0 48 48" class="w-full h-full" fill="currentColor">
<path d="M39.556 13.855C39.556 17 32.6 19.265 24 19.265S8.444 17 8.444 13.855V34.145C8.444 37.3 15.4 39.556 24 39.556s15.556-2.256 15.556-5.411V13.855Z"/>
</svg>
</div>
<h2 class="text-lg font-bold">GradeScanner Pro</h2>
</div>

<div class="flex items-center gap-5">
<nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
<a href="{{ url('/') }}" class="hover:text-primary">Tableau de bord</a>
<a href="{{ url('/importation') }}" class="hover:text-primary">Scans</a>
<a href="{{ url('/exportation') }}" class="hover:text-primary">Archives</a>
<a href="{{ url('/profils') }}" class="text-primary font-bold">Utilisateurs</a>
<a href="{{ url('/modules') }}" class="hover:text-primary">Modules</a>
<a href="{{ url('/validation') }}" class="hover:text-primary">Validation</a>
</nav>
<button type="button" class="hidden sm:block rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold hover:bg-blue-700">
Déconnexion
</button>
</div>
</header>

<div class="flex flex-1">

<!-- MENU LATERAL -->
<aside class="hidden lg:flex flex-col w-72 bg-white border-r border-[#e7ebf3]">
<div class="flex flex-col p-6 h-full justify-between">

<div>
<h1 class="text-lg font-bold">Paramètres</h1>
<p class="text-[#4c669a] text-sm mb-6">Gestion du compte</p>

<nav class="flex flex-col gap-2">

<a href="#informations" class="flex items-center gap-3 px-3 py-3 rounded-lg bg-primary/10 border-l-4 border-primary text-primary font-bold text-sm">
<span class="material-symbols-outlined fill">person</span>
Informations Personnelles
</a>

<a href="#roles" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 text-sm">
<span class="material-symbols-outlined">shield_person</span>
Rôles &amp; Permissions
</a>

<a href="#securite" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 text-sm">
<span class="material-symbols-outlined">lock</span>
Sécurité
</a>

<a href="#notifications" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 text-sm">
<span class="material-symbols-outlined">notifications</span>
Notifications
</a>

</nav>
</div>

<div class="p-4 rounded-xl bg-gray-50 border">
<p class="text-xs text-gray-500 mb-2">Besoin d'aide ?</p>
<a href="mailto:support@gradescanner.com" class="text-sm text-primary font-medium">Contactez le support</a>
</div>

</div>
</aside>

<!-- CONTENU PRINCIPAL -->
<main class="flex-1 overflow-y-auto p-4 lg:p-10">

<div class="max-w-[960px] mx-auto flex flex-col gap-8 pb-20">

<!-- FIL D'ARIANE -->
<nav class="flex flex-wrap gap-2 items-center text-sm">
<a href="{{ url('/') }}" class="text-[#4c669a] hover:text-primary">Accueil</a>
<span>/</span>
<a href="{{ url('/profils') }}" class="text-[#4c669a] hover:text-primary">Paramètres</a>
<span>/</span>
<span class="font-medium">Gestion du Profil</span>
</nav>

<!-- TITRE -->
<div class="flex flex-wrap justify-between gap-3 items-center">
<div>
<h1 class="text-3xl font-bold">Profil et Compte</h1>
<p class="text-[#4c669a] text-base mt-2">Gérez vos informations personnelles, votre rôle et la sécurité de votre compte.</p>
</div>
<button onclick="sauvegarder()" class="rounded-lg bg-primary h-10 px-6 text-white text-sm font-bold hover:bg-blue-700">
Sauvegarder
</button>
</div>

<!-- CARTE PROFIL -->
<section class="bg-white rounded-xl border border-[#e7ebf3] p-6 shadow-sm">
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-6">

<div class="flex gap-6 items-center">
<div class="bg-blue-100 text-primary rounded-full h-24 w-24 flex items-center justify-center">
<span class="material-symbols-outlined text-5xl">person</span>
</div>

<div>
<h3 class="text-xl font-bold">Jean Dupont</h3>
<p class="text-[#4c669a] text-sm">jean.dupont@university.edu</p>
<span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
Administrateur
</span>
</div>
</div>

<button onclick="document.getElementById('avatar').click()" class="rounded-lg h-10 px-4 bg-gray-100 text-sm font-bold">
Changer l'avatar
</button>
<input type="file" id="avatar" accept="image/*" class="hidden"/>
</div>
</section>

<!-- INFORMATIONS PERSONNELLES -->
<section id="informations" class="bg-white rounded-xl border border-[#e7ebf3] p-6 shadow-sm">

<div class="flex items-center gap-3 mb-6 border-b pb-4">
<span class="material-symbols-outlined text-primary">person</span>
<h2 class="text-lg font-bold">Informations Personnelles</h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<div>
<label for="firstName" class="block text-sm font-medium mb-2">Prénom</label>
<input id="firstName" type="text" value="Jean" placeholder="Votre prénom" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div>
<label for="lastName" class="block text-sm font-medium mb-2">Nom</label>
<input id="lastName" type="text" value="Dupont" placeholder="Votre nom" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div>
<label for="email" class="block text-sm font-medium mb-2">Adresse Email</label>
<input id="email" type="email" value="jean.dupont@university.edu" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div>
<label for="phone" class="block text-sm font-medium mb-2">Téléphone</label>
<input id="phone" type="tel" value="+33 6 12 34 56 78" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div class="md:col-span-2">
<label for="department" class="block text-sm font-medium mb-2">Département Académique</label>
<select id="department" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm">
<option value="cs">Informatique &amp; Sciences du Numérique</option>
<option value="math">Mathématiques</option>
<option value="phys">Physique</option>
<option value="lit">Littérature</option>
</select>
</div>

</div>
</section>

<!-- ROLES ET AUTORISATIONS -->
<section id="roles" class="bg-white rounded-xl border border-[#e7ebf3] p-6 shadow-sm">

<div class="flex items-center gap-3 mb-6 border-b pb-4">
<span class="material-symbols-outlined text-primary">shield_person</span>
<h2 class="text-lg font-bold">Rôles et Autorisations</h2>
</div>

<div class="p-4 rounded-lg bg-blue-50 border border-blue-100 mb-6">
<p class="text-sm font-medium">Votre rôle actuel est : <strong class="text-primary">Administrateur</strong></p>
<p class="text-sm text-[#4c669a] mt-1">Les administrateurs ont un accès complet pour gérer les utilisateurs, les archives et les paramètres système.</p>
</div>

<h3 class="text-xs font-bold uppercase tracking-wider mb-3">Autorisations actives</h3>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-[#4c669a]">
<p><span class="text-green-500">✓</span> Scanner et importer des notes</p>
<p><span class="text-green-500">✓</span> Modifier les archives</p>
<p><span class="text-green-500">✓</span> Gérer les comptes utilisateurs</p>
<p><span class="text-green-500">✓</span> Accès aux logs de sécurité</p>
</div>

</section>

<!-- SECURITE -->
<section id="securite" class="bg-white rounded-xl border border-[#e7ebf3] p-6 shadow-sm">

<div class="flex items-center gap-3 mb-6 border-b pb-4">
<span class="material-symbols-outlined text-primary">lock_reset</span>
<h2 class="text-lg font-bold">Sécurité du Compte</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

<div class="flex flex-col gap-4">
<h3 class="font-bold">Changer le mot de passe</h3>

<div>
<label for="currentPwd" class="block text-xs font-medium mb-2">MOT DE PASSE ACTUEL</label>
<input id="currentPwd" type="password" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div>
<label for="newPwd" class="block text-xs font-medium mb-2">NOUVEAU MOT DE PASSE</label>
<input id="newPwd" type="password" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<div>
<label for="confirmPwd" class="block text-xs font-medium mb-2">CONFIRMER LE MOT DE PASSE</label>
<input id="confirmPwd" type="password" class="w-full rounded-lg border border-gray-200 bg-[#f8f9fc] p-2.5 text-sm"/>
</div>

<button onclick="changerMotDePasse()" class="mt-2 w-fit px-4 py-2 bg-white border rounded-lg text-sm font-medium">
Mettre à jour
</button>
</div>

<div class="flex flex-col gap-6">

<div>
<h3 class="font-bold mb-4">Authentification à deux facteurs (2FA)</h3>

<div class="flex items-center justify-between p-4 rounded-lg border bg-[#f8f9fc]">
<div>
<span class="text-sm font-medium">Activer 2FA</span>
<p class="text-xs text-[#4c669a]">Sécurisez votre compte avec un code SMS.</p>
</div>
<input type="checkbox" checked class="w-5 h-5 text-primary"/>
</div>
</div>

<div>
<h3 class="font-bold mb-3">Sessions actives</h3>
<p class="text-sm text-[#4c669a]">Dernière connexion : <strong>Aujourd'hui à 09:42</strong> (Paris, FR)</p>

<button onclick="alert('La déconnexion des autres sessions nécessite une authentification Laravel.')" class="mt-4 flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg border border-red-200 bg-red-50 text-red-600 text-sm font-bold">
<span class="material-symbols-outlined text-lg">logout</span>
Déconnecter les autres sessions
</button>
</div>

</div>
</div>
</section>

<!-- NOTIFICATIONS -->
<section id="notifications" class="bg-white rounded-xl border border-[#e7ebf3] p-6 shadow-sm">
<div class="flex items-center gap-3 mb-4 border-b pb-4">
<span class="material-symbols-outlined text-primary">notifications</span>
<h2 class="text-lg font-bold">Notifications</h2>
</div>
<p class="text-sm text-[#4c669a]">Configurez ici vos préférences de notifications.</p>
</section>

</div>
</main>
</div>
</div>

<script>
function sauvegarder() {
const profil = {
prenom: document.getElementById('firstName').value,
nom: document.getElementById('lastName').value,
email: document.getElementById('email').value,
telephone: document.getElementById('phone').value,
departement: document.getElementById('department').value
};

localStorage.setItem('gradescanner_profil', JSON.stringify(profil));
alert('Informations enregistrées dans ce navigateur.');
}

function changerMotDePasse() {
const actuel = document.getElementById('currentPwd').value;
const nouveau = document.getElementById('newPwd').value;
const confirmation = document.getElementById('confirmPwd').value;

if (!actuel || !nouveau || !confirmation) {
alert('Veuillez remplir tous les champs du mot de passe.');
return;
}

if (nouveau !== confirmation) {
alert('Les deux nouveaux mots de passe ne correspondent pas.');
return;
}

alert('Le changement du mot de passe doit être connecté au système d’authentification Laravel.');
}
</script>

</body>
</html>