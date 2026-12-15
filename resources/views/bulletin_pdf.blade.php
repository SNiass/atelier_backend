
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin EduSecure</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #08751b;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #08751b;
            font-size: 26px;
        }

        h2 {
            font-size: 20px;
            margin-top: 20px;
        }

        h3 {
            color: #08751b;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #08751b;
            color: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 9px;
            text-align: center;
        }

        .info {
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .resultat {
            margin-top: 25px;
            padding: 15px;
            border: 1px solid #08751b;
        }

        .decision {
            margin-top: 25px;
            border: 2px solid #999;
            padding: 20px;
            text-align: center;
        }

        .admis {
            color: #08751b;
            font-size: 22px;
            font-weight: bold;
        }

        .ajourne {
            color: #cc0000;
            font-size: 22px;
            font-weight: bold;
        }

        .signatures {
            width: 100%;
            margin-top: 65px;
        }

        .signatures td {
            border: none;
            padding: 15px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>EDUSECURE</h1>
    <p>Système de gestion et de sécurisation des notes</p>
    <h2>BULLETIN DE NOTES</h2>
    <p>Année académique : 2026-2027</p>
</div>

<h3>INFORMATIONS DE L'ÉTUDIANT</h3>

<div class="info">
    <strong>Matricule :</strong> {{ $etudiant->matricule }}<br>
    <strong>Nom :</strong> {{ $etudiant->nom }}<br>
    <strong>Prénom :</strong> {{ $etudiant->prenom }}<br>
    <strong>Classe :</strong> {{ $etudiant->classe->nom ?? 'Non renseignée' }}<br>
    <strong>Filière :</strong> {{ $etudiant->classe->filiere->nom ?? 'Non renseignée' }}
</div>

<h3>DÉTAIL DES RÉSULTATS</h3>

<table>
    <thead>
        <tr>
            <th>Matière</th>
            <th>Coefficient</th>
            <th>Moyenne / 20</th>
            <th>Nombre de notes</th>
        </tr>
    </thead>
    <tbody>
        @forelse($matieres as $matiere)
            <tr>
                <td>{{ $matiere['module'] }}</td>
                <td>{{ $matiere['coefficient'] }}</td>
                <td>{{ number_format($matiere['moyenne'], 2, ',', ' ') }}</td>
                <td>{{ $matiere['nombre_notes'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Aucune note validée.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="resultat">
    <h3>RÉSULTAT GÉNÉRAL</h3>
    <strong>Moyenne générale :</strong>

    @if($moyenneGenerale !== null)
        {{ number_format($moyenneGenerale, 2, ',', ' ') }}/20
    @else
        Non disponible
    @endif
</div>

<div class="decision">
    <h3>DÉCISION DU JURY</h3>

    @if($etudiant->deliberation)
        <p class="{{ $etudiant->deliberation->decision === 'admis' ? 'admis' : 'ajourne' }}">
            {{ $etudiant->deliberation->decision === 'admis' ? 'ADMIS' : 'AJOURNÉ' }}
        </p>

        <p>
            <strong>Appréciation :</strong><br>
            {{ $etudiant->deliberation->appreciation ?? 'Aucune appréciation renseignée.' }}
        </p>

        <p>
            Date :
            {{ $etudiant->deliberation->date_deliberation->format('d/m/Y') }}
        </p>
    @else
        <p>Décision en attente de délibération.</p>
    @endif
</div>

<table class="signatures">
    <tr>
        <td>
            <strong>Le responsable</strong>
            <br><br><br><br>
            Signature
        </td>
        <td>
            <strong>Le président du jury</strong>
            <br><br><br><br>
            Signature et cachet
        </td>
    </tr>
</table>

<div class="footer">
    Document généré par EduSecure. Les notes affichées sont les notes validées.
</div>

</body>
</html>
