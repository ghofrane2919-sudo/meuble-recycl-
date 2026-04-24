<?php session_start(); 
include "config.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
body {
  font-family: Arial;
  background: #f5f5f0;
}

.form-container {
  width: 350px;
  margin: 80px auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
}

input {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 5px;
}

button {
  width: 100%;
  padding: 10px;
  background: #2e7d32;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background: #1b5e20;
}
</style>
</head>
<body>
<h2>Se connecter</h2>
<form method="POST">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Mot de passe" required>
  <button type="submit">Login</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = $_POST["email"];
  $password = $_POST["password"];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
       $_SESSION["user"] = $email;
       header("Location: index.php");
      } else {
      echo "Email ou mot de passe incorrect ❌";
      }
}
    ?>
</body>
</html>