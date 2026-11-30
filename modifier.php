
<?php
require_once "db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM etudiants WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Etudiant introuvable");
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST["nom"]);
    $note = $_POST["note"];

    if ($nom == "" || $note == "") {
        $erreur = "Tous les champs sont obligatoires.";
    } else {

        $sql = "UPDATE etudiants
                SET nom = ?, note = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $note, $id]);

        header("Location: index.php");
        exit;
    }
}

include "header.php";
?>

<h2>Modifier un étudiant</h2>

<p><?php echo $erreur; ?></p>

<form method="POST">

    <label>Nom :</label>

    <input type="text" name="nom"
           value="<?php echo htmlspecialchars($etudiant["nom"]); ?>"
           required>

    <br><br>

    <label>Note :</label>

    <input type="number" name="note"
           min="0" max="20" step="0.01"
           value="<?php echo $etudiant["note"]; ?>"
           required>

    <br><br>

    <button type="submit">Modifier</button>

</form>

<a href="index.php">Retour</a>

<?php include "footer.php"; ?>
