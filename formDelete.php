<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>
    <!-- Formulaire de suppression en méthode POST vers deletePerson.php (Slide 102) -->
    <form action="deletePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id" required><br><br>

        <input type="submit" value="Supprimer">
        <!-- Bouton Annuler pour revenir à l'accueil -->
        <a href="index.php"><button type="button">Annuler</button></a>
    </form>
</body>
</html>
