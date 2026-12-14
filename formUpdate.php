<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>
    <!-- Formulaire de mise à jour en méthode POST vers updatePerson.php (Slide 98) -->
    <form action="updatePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id" required><br><br>

        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required><br><br>

        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required><br><br>

        <label for="form_points">Points:</label>
        <input type="number" step="any" name="valPoints" id="form_points" required><br><br>

        <input type="submit" value="Edit">
        <!-- Bouton Annuler pour revenir à l'accueil -->
        <a href="index.php"><button type="button">Annuler</button></a>
    </form>
</body>
</html>
