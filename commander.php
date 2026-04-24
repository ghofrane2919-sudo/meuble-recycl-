<?php
session_start();
include "config.php";

if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit();
}

$cart = $_SESSION["cart"] ?? [];

if (empty($cart)) {
  echo "Votre panier est vide 🛒";
  exit();
}

$user = $_SESSION["user"];

foreach ($cart as $item) {

  $name = $item["name"];
  $price = $item["price"];

  $sql = "INSERT INTO commandes (user_email, produit_name, price)
          VALUES ('$user', '$name', '$price')";

  $conn->query($sql);
}

unset($_SESSION["cart"]);

echo "<h2>Commande confirmée ✅</h2>";
echo "<a href='index.php'>Retour aux produits</a>";
?>