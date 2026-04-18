<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>UPF - Inscription Étudiant</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 20px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { color: #004a99; text-align: center; border-bottom: 2px solid #004a99; padding-bottom: 10px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #004a99; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        button:hover { background: #003366; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>🎓 Inscription Smart Campus</h2>
        <form action="{{ route('etudiants.store') }}" method="POST">
            @csrf
            <input type="text" name="cin" placeholder="Numéro de CIN" required>
            <input type="text" name="cne" placeholder="Numéro de CNE" required>
            <input type="text" name="nom" placeholder="Nom de l'étudiant" required>
            <input type="text" name="prenom" placeholder="Prénom de l'étudiant" required>
            <input type="email" name="email" placeholder="Email Universitaire (@upf.ac.ma)" required>
            <select name="filiere" required>
                <option value="">Sélectionnez une filière</option>
                <option value="Génie Informatique">Génie Informatique</option>
                <option value="Génie Civil">Génie Civil</option>
                <option value="Management">Management</option>
            </select>
            <input type="number" name="annee" placeholder="Année (ex: 2)" min="1" max="5" required>
            <button type="submit">Enregistrer l'étudiant</button>
        </form>
    </div>
</body>
</html>