<?php
// Vérification que le formulaire a été soumis via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données saisies par l'utilisateur(slide 92)
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = $_POST['valPoints'];

    try {
        // Connexion à la base de données db_persons
        $pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparation et exécution de la requête SQL d'insertion
        $sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points
        ]);

        // Redirection vers la page principale(slide 93)
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de l'insertion : " . $e->getMessage());
    }
}
?>
