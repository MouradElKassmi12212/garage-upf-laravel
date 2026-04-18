<!DOCTYPE html>
<html>
<head>
    <title>Garage UPF - Ajouter</title>
    <style>
        body { font-family: sans-serif; padding: 50px; background: #f4f4f4; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 400px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 90%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
    </style>
</head>
<body>
    <h2>🚗 Enregistrer un nouveau véhicule</h2>
    <form action="{{ route('vehicule.store') }}" method="POST">
        @csrf <input type="text" name="immatriculation" placeholder="Plaque d'immatriculation" required>
        <input type="text" name="marque" placeholder="Marque (ex: Dacia)" required>
        <input type="text" name="modele" placeholder="Modèle (ex: Logan)" required>
        <input type="text" name="client_nom" placeholder="Nom du propriétaire" required>
        <textarea name="description_panne" placeholder="Problème constaté..."></textarea>
        <button type="submit">Ajouter au garage</button>
    </form>
</body>
</html>v