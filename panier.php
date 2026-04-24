<?php
session_start();

$cart = $_SESSION["cart"] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Panier</title>

<style>
body {
  font-family: Arial;
  background-color: antiquewhite;
}

header {
  display: flex;
  justify-content: space-between;
  padding: 15px 40px;
  background-color: rgb(241, 210, 168);
  color: white;
}

.container {
  width: 80%;
  margin: 40px auto;
}

h2 {
  text-align: center;
}

.item {
  display: flex;
  justify-content: space-between;
  background: white;
  padding: 15px;
  margin: 10px 0;
  border-radius: 8px;
}

.total {
  text-align: right;
  margin-top: 20px;
  font-size: 20px;
}

p {
  text-align: center;
}

.btn {
  background: red;
  color: white;
  padding: 8px 12px;
  text-decoration: none;
  border-radius: 5px;
  margin: 5px;
}

nav a {
  margin: 0 10px;
  color: black;
  text-decoration: none;
  background-color: antiquewhite;
  padding: 5px 10px;
  border-radius: 5px;
}
</style>

</head>

<body>

<div class="container">

<header>
  <h2>🛒 Votre Panier</h2>
  <nav>
    <a href="index.php">Produits</a>
  </nav>
</header>

<?php if (empty($cart)): ?>
  <p>Votre panier est vide 🛒</p>
<?php else: ?>

  <?php foreach ($cart as $index => $item): ?>
    <div class="item">
      <span>
        <?= $item["name"] ?> - <?= $item["price"] ?> DT
      </span>

      <a class="btn" href="delete.php?id=<?= $index ?>">X</a>
    </div>

    <?php $total += $item["price"]; ?>
  <?php endforeach; ?>

  <div class="total">
    Total: <?= $total ?> DT
  </div>

<?php endif; ?>

</div>

<p>
  <a href="index.php" class="btn">Continuer l'achat</a>
  <a href="commander.php" class="btn">Commander</a>
</p>

</body>
</html>