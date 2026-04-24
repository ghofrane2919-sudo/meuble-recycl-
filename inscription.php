<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription</title>

<style>
body {
  font-family: Arial;
  background: #f5f5f0;
}

.form-container {
  width: 350px;
  margin: 80px auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
}

input {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 5px;
}

button {
  width: 100%;
  padding: 10px;
  background: #2e7d32;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background: #1b5e20;
}

</style>
</head>

<body>

<div class="form-container">
  <h2>S’inscrire</h2>
  <?php
    include "config.php";
  ?>
  <form onsubmit="" method="POST">
    <input name="nom" type="text" placeholder="Nom complet" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Mot de passe" required>
    <input type="password" placeholder="Confirmer mot de passe" required>

    <a href="index.php"><p><button type="submit">Créer un compte</button></p></a>
  </form>
  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "INSERT INTO users (nom, email, password)
          VALUES ('$nom', '$email', '$password')";
    if ($conn->query($sql)) {
    echo "Inscription réussie ✅";
    } else {
        echo "Erreur ❌";
      }
    }
  ?>
</div>

</body>
</html>