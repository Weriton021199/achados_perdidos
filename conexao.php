<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "achados_perdidos";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (!is_dir("uploads")) {
    mkdir("uploads", 0775, true);
}
?>