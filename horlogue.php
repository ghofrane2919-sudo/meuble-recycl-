<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horlogue</title>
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
        <img src="horlogue.jfif" alt="">
        <p>WOOD watch</p>
        <p>40 DT</p>
        <a href="add.php?name=WOOD watch&price=40">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (34).jfif" alt="">
        <p>UNO watch</p>
        <p>25 DT</p>
        <a href="add.php?name=UNO watch&price=25">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (52).jfif" alt="">
        <p>KEYS watch</p>
        <p>59 DT</p>
        <a href="add.php?name=KEYS watch&price=59">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (53).jfif" alt="">
        <p>WATCH watch</p>
        <p>69 DT</p>
        <a href="add.php?name=WATCH watch&price=69">
        <button>Ajouter au panier</button>
        </a>
    </div>
     <div class="card">
        <img src="télécharger (54).jfif" alt="">
        <p>SEA watch</p>
        <p>65 DT</p>
        <a href="add.php?name=SEA watch&price=65">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (55).jfif" alt="">
        <p>DIY watch</p>
        <p>49 DT</p>
        <a href="add.php?name=DIY watch&price=49">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
</body>
</html>