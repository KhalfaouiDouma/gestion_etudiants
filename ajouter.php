
<?php
require_once "db.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST["nom"]);
    $note = $_POST["note"];

    if ($nom == "" || $note == "") {
        $erreur = "Tous les champs sont obligatoires.";
    } else {

        $sql = "INSERT INTO etudiants (nom, note)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $note]);

        header("Location: index.php");
        exit;
    }
}

include "header.php";
?>

<h2>Ajouter un étudiant</h2>

<p><?php echo $erreur; ?></p>

<form method="POST">

    <label>Nom :</label>
    <input type="text" name="nom" required>

    <br><br>

    <label>Note :</label>
    <input type="number" name="note"
           min="0" max="20" step="0.01" required>

    <br><br>

    <button type="submit">Ajouter</button>

</form>

<a href="index.php">Retour</a>

<?php include "footer.php"; ?>