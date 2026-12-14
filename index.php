<?php
// Paramètres de connexion à la base de données db_persons(Slide 84)
$host = "localhost";
$port = 3306;
$dbname = "db_persons";
$user = "root";
$pass = "";

try {
    // Connexion au serveur SGBD via PDO (slide 80) 
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération de toutes les personnes de la table person
    $stmt = $pdo->query("SELECT * FROM person");
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcul du nombre total de lignes et de la somme des points
    $nbLignes = count($persons);
    $totalPoints = 0;
    foreach ($persons as $p) {
        $totalPoints += $p['points'];
    }
} catch (PDOException $e) {
    die("Erreur SGBD : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini-App Gestion des Personnes</title>
    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Tableau principal d'affichage des personnes -->
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                <!-- Boucle d'affichage de chaque ligne enregistrée en base -->
                <?php foreach ($persons as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['nom']) ?></td>
                    <td><?= htmlspecialchars($p['prenom']) ?></td>
                    <td><?= htmlspecialchars($p['points']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <!-- Ligne récapitulative : nombre de lignes et total des points -->
                <tr class="summary-row">
                    <td colspan="2"><?= $nbLignes ?> ligne(s)</td>
                    <td colspan="2" style="text-align: right;">Total point(s)= <?= $totalPoints ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Barre des boutons d'action -->
        <div class="actions">
            <a href="dataJson.php" class="btn btn-console">Console Tableau</a>
            <a href="formDelete.php" class="btn btn-supprimer">Supprimer</a>
            <a href="formUpdate.php" class="btn btn-modifier">Modifier</a>
            <a href="formAdd.php" class="btn btn-ajouter">Ajouter</a>
        </div>
    </div>
</body>
</html>
