<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h2>Digite seu nome</h2>
    <form method = "post" action = "cadastro.php">
        <label for="nome" id="nome">digite</label><br>
        <input type="text" name="nome" required><br>
        <input type="submit" value = "enviar">
    </form>
<?php

$servername= "localhost";
$username = "root";
$password = '';
$dbname = "categoria";

$conn = new PDO("mysql:host=localhost;dbname=$dbname",$username, $password);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nome = $_POST["nome"];
}

$query = $conn -> prepare("INSERT INTO categoria(nome) VALUES (":nome")");
$query = bindvalue(":nome" , $nome);
$query -> execute();

?>
</body>