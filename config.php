<?php
$conn = new mysqli("localhost", "root", "", "meuble_recycle");

if ($conn->connect_error) {
  die("Erreur connexion");
}
?>