<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "note";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

echo "Connexion réussie à la base de données note !";
?>