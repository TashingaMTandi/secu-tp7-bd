<?php
// Vérification de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des nouvelles valeurs et de l'ID cible
    $id = $_POST['valId'];
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = $_POST['valPoints'];

    try {
        // Connexion au serveur SGBD
        $pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Requête SQL de mise à jour ciblant l'ID spécifié (Slide 99)
        $sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points,
            ':id' => $id
        ]);

        // Redirection vers la page principale
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
}
?>
