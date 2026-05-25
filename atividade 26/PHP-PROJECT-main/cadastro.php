<?php

include_once 'config.php';

$bd = conexao();

$nome = $_POST["nome"];
$email = $_POST["email"];
$numero = $_POST["numero"];
$cpf = $_POST["cpf"];
$endereco = $_POST["endereco"];

$sql = "INSERT INTO usuarios (nome, email, numero, cpf, endereco)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $bd->prepare($sql);

$stmt->execute([$nome, $email, $numero, $cpf, $endereco]);

header("Location: index.php");
exit;
