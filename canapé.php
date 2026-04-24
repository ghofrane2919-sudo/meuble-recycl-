<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canapé</title>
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
    <header>CANAPE RECYCLE
    <nav>
    <a href="panier.php">🛒 Panier</a>
    <a href="index.php">Produits</a>
    </nav>
    </header>
    <section>
    <div class="card">
        <img src="canapé.jfif" alt="">
        <p>UNIQUE canapé</p>
        <p>45 DT</p>
        <a href="add.php?name=UNIQUE canapé&price=45">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (9).jfif" alt="">
        <p>TREE canapé</p>
        <p>115 DT</p>
        <a href="add.php?name=TREE canapé&price=115">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (26).jfif" alt="">
        <p>ADIDAS canapé</p>
        <p>189 DT</p>
        <a href="add.php?name=ADIDAS canapé&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="cow.jfif" alt="">
        <p>COW canapé</p>
        <p>189 DT</p>
        <a href="add.php?name=COW canapéprice=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
     <div class="card">
        <img src="gorilla.jfif" alt="">
        <p>GORILLA canapé</p>
        <p>163 DT</p>
        <a href="add.php?name=GORILLA canapé&price=163">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="Upcycled Couch.jfif" alt="">
        <p>WOOD canapé</p>
        <p>179 DT</p>
        <a href="add.php?name=WOOD canapé&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
    <section>
        <div class="card">
        <img src="télécharger (29).jfif" alt="">
        <p>KIDS canapé</p>
        <p>135 DT</p>
        <a href="add.php?name=KIDS canapé<&price=135">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
</body>
</html>