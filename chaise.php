<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chaise</title>
    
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
    <header>CHISE RECYCLE
    <nav>
    <a href="panier.php">🛒 Panier</a>
    <a href="index.php">Produits</a>
    </nav>
    </header>
    <section>
    <div class="card">
        <img src="télécharger (2).jfif" alt="">
        <p>porte vétements</p>
        <p>30 DT</p>
        <a href="add.php?name=porte vétements&price=30">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (24).jfif" alt="">
        <p>FANCY chair</p>
        <p>110 DT</p>
        <a href="add.php?name=FANCY chair&price=110">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (25).jfif" alt="">
        <p>chaise du jardin</p>
        <p>65 DT</p>
        <a href="add.php?name=chaise du jardin&price=65">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="canapé2.jfif" alt="">
        <p>CUTE table 1</p>
        <p>115 DT</p>
        <a href="add.php?name=CUTE table 1&price=115">
     <button>Ajouter au panier</button>
     </a>
    </div>
    <div class="card">
        <img src="télécharger (23).jfif" alt="">
        <p>CLASSY chaise</p>
        <p>150 DT</p>
        <a href="add.php?name=CLASSY chaise&price=150">
        <button>Ajouter au panier</button>
        </a>
    </div>
    <div class="card">
        <img src="télécharger (21).jfif" alt="">
        <p>MIMI chaise</p>
        <p>79 DT</p>
        <a href="add.php?name=MIMI chaise&price=79">
        <button>Ajouter au panier</button>
        </a>
    </div>
    </section>
    <section>
        <div class="card">
        <img src="Egg Chair _ About Arch.jfif">
        <p>EGG chaise</p>
        <p>69 DT</p>
        <a href="add.php?name=EGG chaise&price=69">
        <button>Ajouter au panier</button>
        </a>
        </div>
    
    </section>
</body>
</html>