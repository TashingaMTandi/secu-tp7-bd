<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>
<body>
    <!-- Formulaire d'insertion en méthode POST vers addPerson.php (Slide 90) -->
    <form action="addPerson.php" method="POST">
        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required><br><br>

        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required><br><br>

        <label for="form_points">Points:</label>
        <input type="number" step="any" name="valPoints" id="form_points" required><br><br>

        <input type="submit" value="Insérer">
        <!-- Bouton Annuler pour revenir à l'accueil (Slide 103) -->
        <a href="index.php"><button type="button">Annuler</button></a>
    </form>
</body>
</html>
