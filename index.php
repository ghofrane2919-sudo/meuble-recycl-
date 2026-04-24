<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Meubles Recyclés</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f5f0;
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    header {
      display: flex;
      justify-content: space-between;
      padding: 15px 40px;
      background: #2e7d32;
      color: white;
    }
    nav a {
      margin: 0 10px;
      color: white;
      text-decoration: none;
    }
    .hero {
      height: 400px;
      background: url('https://images.unsplash.com/photo-1505691938895-1758d7feb511') center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
    }
    .hero button {
      padding: 10px 20px;
      margin-top: 10px;
      background: #81c784;
      border: none;
      cursor: pointer;
    }
    .products {
      display: flex;
      justify-content: space-around;
      padding: 40px;
    }
    .products img {
     width: 100%;
     height: 60%;

    }
    .card {
      background: white;
      padding: 15px;
      width: 200px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .story {
      display: flex;
      padding: 40px;
      align-items: center;
    }
    .story img {
      width: 15%;
    }
    .story div {
      padding: 20px;
    }
    footer {
      background: #2e7d32;
      color: white;
      text-align: center;
      padding: 20px;
    }
    .btn {
      padding: 10px 20px;
      background: #81c784;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #2e7d32;
      transform: scale(1.05);
    }
    div a{
      text-decoration: none;
    }
  </style>
</head>
<body>
<header>
  <h2>EcoMeuble</h2>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="index.php">Produits</a>
    <a href="tel:72 459 752">Contact</a>
    <a href="panier.php">🛒 Panier</a>
    <a href="inscription.php">S'inscrire</a>
    <?php
    if (isset($_SESSION["user"])) {
       echo "Bienvenue " . $_SESSION["user"];
       echo ' | <a href="logout.php">Logout</a>';
    } else {
       echo '<a href="login.php" >login</a>';
      }
    ?>
  </nav>
</header>

<section class="hero">
  <h1>Donnez une seconde vie aux meubles ♻️</h1>
  <a href="index.php" class="btn">Découvrir</a>
</section>

<section class="products">
  <div class="card">
    <img src="télécharger (2).jfif">
    <a href="chaise.php"><h3>Chaise</h3></a>
    
  </div>
  <div class="card">
    <img src="télécharger (14).jfif">
    <a href="table.php"><h3>Table</h3></a>
    
  </div>
  <div class="card">
    <img src="canapé.jfif">
    <a href="canapé.php"><h3>Canapé</h3></a>
    
  </div>
  <div class="card">
    <img src="télécharger (7).jfif">
    <a href="mirroir.php"><h3>Mirroir</h3></a>
    
  </div>
  <div class="card">
    <img src="télécharger (5).jfif">
    <a href="lampe.php"><h3>Lampe</h3></a>
    
  </div>
  <div class="card">
    <img src="horlogue.jfif">
    <a href="horlogue.php"><h3>Horlogue</h3></a>
    
  </div>
</section>

<section class="story">
  <img src="Histoire.jfif">
  <div>
    <a href="histoire.php"><h2>Notre histoire</h2></a>
    <p>Chaque meuble est restauré avec soin pour protéger l'environnement et donner une nouvelle vie aux matériaux.</p>
  </div>
</section>

<footer>
  <p>© 2026 EcoMeuble - Tous droits réservés</p>
</footer>

</body>
</html>
