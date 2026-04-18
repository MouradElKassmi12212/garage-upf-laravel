<!DOCTYPE html>
<html>
<head>
    <title>Liste du Garage</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>🚗 Voitures actuellement au garage</h1>
    <a href="{{ url('/vehicules/ajouter') }}">➕ Ajouter une nouvelle voiture</a>
    
    <table>
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Client</th>
                <th>Panne</th>
                <th>Date d'entrée</th>
            </tr>
        </thead>
        <tbody>
            @foreach($voitures as $v)
            <tr>
                <td>{{ $v->immatriculation }}</td>
                <td>{{ $v->marque }}</td>
                <td>{{ $v->modele }}</td>
                <td>{{ $v->client_nom }}</td>
                <td>{{ $v->description_panne }}</td>
                <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>