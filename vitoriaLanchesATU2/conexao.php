<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "vitoria_lanches2";

// Conecta ao banco
$conn = mysqli_connect($host, $user, $pass, $db);

// Verifica conexão
if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

