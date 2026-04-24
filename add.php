<?php
session_start();

if (!isset($_SESSION["cart"])) {
  $_SESSION["cart"] = [];
}

$name = $_GET["name"];
$price = $_GET["price"];

$_SESSION["cart"][] = [
  "name" => $name,
  "price" => $price
];

header("Location: panier.php");
exit();
?>