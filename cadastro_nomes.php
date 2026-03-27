<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro de nomes</title>
</head>
<body>
    <h2>Digite seu nome</h2>
    <form method = "post" action = "cadastro_nomes.php">
        <label for="nome" id="nome">digite</label><br>
        <input type="text" name="nome" required><br>
        <input type="submit" value = "enviar">
    </form>
<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nome = $_POST["nome"];
}

$query = $conn -> prepare("INSERT INTO alunos(nome) VALUES (:nome)");
$query -> bindvalue(":nome", $nome);
$query -> execute();

?>
</body>
</html>