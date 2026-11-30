
<?php
require_once "db.php";

$sql = "SELECT * FROM etudiants";
$resultat = $pdo->query($sql);

include "header.php";
?>

<h2>Liste des étudiants</h2>

<a href="ajouter.php">Ajouter un étudiant</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Note</th>
        <th>Actions</th>
    </tr>

    <?php while ($etudiant = $resultat->fetch(PDO::FETCH_ASSOC)) { ?>

    <tr>
        <td><?php echo $etudiant["id"]; ?></td>
        <td><?php echo htmlspecialchars($etudiant["nom"]); ?></td>
        <td><?php echo $etudiant["note"]; ?></td>

        <td>
            <a href="modifier.php?id=<?php echo $etudiant["id"]; ?>">
                Modifier
            </a>

            <form action="supprimer.php" method="POST"
                  style="display:inline;"
                  onsubmit="return confirm('Voulez-vous supprimer cet étudiant ?');">

                <input type="hidden" name="id"
                       value="<?php echo $etudiant["id"]; ?>">

                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

<?php include "footer.php"; ?>
