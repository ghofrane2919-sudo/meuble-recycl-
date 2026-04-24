<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mirroire</title>
    <script src="script.js"></script>
    <style>
    body{
        background-color: lightgreen;
    }
    header {
      display: flex;
      justify-content: space-between;
      padding: 15px 40px;
      background: #2e7d32;
      color: white;
    }
    section{
        display: flex;
      justify-content: space-around;
      padding: 40px;
    }
    div{
      background: white;
      padding: 15px;
      width: 200px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    nav a {
      margin: 0 10px;
      color: white;
      text-decoration: none;
    }
    img{
        width:100%;
        height: 60%;
    }
    button {
       transition: 0.3s;
    }

    button:active {
      transform: scale(0.9);
    }
    button:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
    }
    .card {
       transition: 0.3s;
    }

    .card:hover {
       transform: scale(1.05);
    }
    </style>
</head>
<body>
    <header>MIRROIRE RECYCLE
    <nav>
    <a href="panier.php">🛒 Panier</a>
    <a href="index.php">Produits</a>
    </nav>
    </header>
    <section>
    <div class="card">
        <img src="télécharger (7).jfif" alt="">
        <p>GARDEN mirror 1</p>
        <p>45 DT</p>
        <a href="add.php?name=GARDEN mirror 1&price=45">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (6).jfif" alt="">
        <p>GARDEN mirror 2</p>
        <p>115 DT</p>
        <a href="add.php?name=GARDEN mirror 2&price=115">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (8).jfif" alt="">
        <p>MYSTERIES mirror</p>
        <p>189 DT</p>
        <a href="add.php?name=MYSTERIES mirror&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (31).jfif" alt="">
        <p>FURR mirror</p>
        <p>189 DT</p>
        <a href="add.php?name=FURR mirror&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
     <div class="card">
        <img src="télécharger (35).jfif" alt="">
        <p>MONEY mirror</p>
        <p>163 DT</p>
        <a href="add.php?name=MONEY mirror&price=163">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (36).jfif" alt="">
        <p>KNIFE mirror</p>
        <p>179 DT</p>
        <a href="add.php?name=KNIFE mirror&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
    <section>
        <div class="card">
        <img src="télécharger (37).jfif" alt="">
        <p>WATER mirror</p>
        <p>189 DT</p>
        <a href="add.php?name=WATER mirror&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (38).jfif" alt="">
        <p>FIRE mirror</p>
        <p>189 DT</p>
        <a href="add.php?name=FIRE mirror&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
     <div class="card">
        <img src="télécharger (39).jfif" alt="">
        <p>CD mirror</p>
        <p>163 DT</p>
        <a href="add.php?name=CD mirror&price=163">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (40).jfif" alt="">
        <p>SKATE mirror</p>
        <p>179 DT</p>
        <a href="add.php?name=SKATE mirror&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (41).jfif" alt="">
        <p>UNO mirror</p>
        <p>179 DT</p>
        <a href="add.php?name=UNO mirror&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
</body>
</html>