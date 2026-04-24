<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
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
    <header>TABLE RECYCLE
    <nav>
    <a href="panier.php">🛒 Panier</a>
    <a href="index.php">Produits</a>
    </nav>
    </header>
    <section>
    <div class="card">
        <img src="Espace de travail - Wood Designs.jfif" alt="">
        <p>table décoratif</p>
        <p>45 DT</p>
        <a href="add.php?name=table décoratif&price=45">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (3).jfif" alt="">
        <p>CUTE table 1</p>
        <p>115 DT</p>
        <a href="add.php?name=CUTE table 1&price=115">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (4).jfif" alt="">
        <p>CUTE table 2</p>
        <p>135 DT</p>
        <a href="add.php?name=CUTE table 2&price=135">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (13).jfif" alt="">
        <p>LEAF table</p>
        <p>189 DT</p>
        <a href="add.php?name=LEAF table&price=189">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (14).jfif" alt="">
        <p>FANCY table 1</p>
        <p>250 DT</p>
        <a href="add.php?name=FANCY table 1&price=250">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (15).jfif" alt="">
        <p>FANCY table 2</p>
        <p>179 DT</p>
        <a href="add.php?name=FANCY table 2&price=179">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
    <section>
    <div class="card">
        <img src="télécharger (16).jfif" alt="">
        <p>FANCY table 3</p>
        <p>163 DT</p>
        <a href="add.php?name=FANCY table 3&price=163">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (17).jfif" alt="">
        <p>CUP table</p>
        <p>99 DT</p>
        <a href="add.php?name=CUP table&price=99">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="DIY coffee table.jfif" alt="">
        <p>WOOD table 1</p>
        <p>89 DT</p>
        <a href="add.php?name=WOOD table 1&price=89">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (10).jfif" alt="">
        <p>WOOD table 2</p>
        <p>165 DT</p>
        <a href="add.php?name=WOOD table 2&price=165">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
</body>
</html>