<!DOCTYPE html>
<html>
<head>
    <title>UPF - Liste des Étudiants</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #004a99; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>🎓 Liste des Étudiants - Université Privée de Fès</h1>
    <a href="{{ route('etudiants.create') }}" class="btn-add">➕ Inscrire un nouvel étudiant</a>
    
    <table>
        <thead>
            <tr>
                <th>CIN</th>
                <th>CNE</th>
                <th>Nom Complet</th>
                <th>Filière</th>
                <th>Année</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $e)
            <tr>
                <td>{{ $e->cin }}</td>
                <td>{{ $e->cne }}</td>
                <td>{{ $e->nom }} {{ $e->prenom }}</td>
                <td>{{ $e->filiere }}</td>
                <td>{{ $e->annee }}ème année</td>
                <td>{{ $e->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>