<?php
$conn = new mysqli("host", "username", "password", "dbname");

if ($conn->connect_error) {
    die("Erreur connexion");
}
?>
