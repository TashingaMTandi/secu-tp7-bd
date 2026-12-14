<?php
// Connexion à la base de données pour récupérer les données en JSON
try {
    $pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Sélection de toutes les lignes (Slide 50)
    $stmt = $pdo->query("SELECT * FROM person");
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Conversion du tableau associatif PHP en chaîne JSON formatée
    $jsonData = json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau - JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Données de la table (Format JSON)</h3>
        // Affichage formaté du JSON //
        <pre class="json-box"><?= htmlspecialchars($jsonData) ?></pre>
        
        // Bouton de retour vers la page principale//
        <div class="actions">
            <a href="index.php" class="btn btn-modifier">Retour</a>
        </div>
    </div>
</body>
</html>

