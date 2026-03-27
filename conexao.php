<?php
$servername= "localhost";
$username = "root";
$password = '';
$dbname = "categorias_alunos";

$conn = new PDO("mysql:host=$servername;dbname=$dbname",$username, $password);