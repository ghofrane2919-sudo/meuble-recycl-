<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampe</title>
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
    <header>LAMPE RECYCLE
    <nav>
    <a href="panier.php">🛒 Panier</a>
    <a href="index.php">Produits</a>
    </nav>
    </header>
    <section>
    <div class="card">
        <img src="télécharger (5).jfif" alt="">
        <p>TREE lamp 1</p>
        <p>45 DT</p>
        <a href="add.php?name=TREE lamp 1&price=45">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (11).jfif" alt="">
        <p>MOON lamp</p>
        <p>115 DT</p>
        <a href="add.php?name=MOON lamp&price=115">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (12).jfif" alt="">
        <p>FANCY lamp</p>
        <p>189 DT</p>
        <a href="add.php?name=FANCY lamp&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (30).jfif" alt="">
        <p>PHONE lamp</p>
        <p>189 DT</p>
        <a href="add.php?name=PHONE lamp&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
     <div class="card">
        <img src="télécharger (50).jfif" alt="">
        <p>ROSE lamp</p>
        <p>163 DT</p>
        <a href="add.php?name=ROSE lamp&price=163">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (51).jfif" alt="">
        <p>CLOUD lamp</p>
        <p>179 DT</p>
        <a href="add.php?name=CLOUD lamp&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
    <section>
        <div class="card">
        <img src="lámpara de Minecraft.jfif" alt="">
        <p>MINECRAFT lamp 1</p>
        <p>189 DT</p>
        <a href="add.php?name=MINECRAFT lamp 1&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="Cardboard Shoji Lantern.jfif" alt="">
        <p>MINECRAFT lamp 2</p>
        <p>189 DT</p>
        <a href="add.php?name=MINECRAFT lamp 2&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
</body>
</html>