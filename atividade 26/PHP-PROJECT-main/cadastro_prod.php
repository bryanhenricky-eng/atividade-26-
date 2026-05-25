<?php

include_once 'config.php';

$bd = conexao();

$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$preco = $_POST["preco"];
$estoque = $_POST["estoque"];

//Se preco > 0 
// 1. Processar a imagem corretamente usando $_FILES
$imagemCaminho = null; // Valor padrão caso não envie foto

if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
    $pastaDestino = "uploads/";

    // Cria a pasta uploads se ela não existir
    if (!is_dir($pastaDestino)) {
        mkdir($pastaDestino, 0755, true);
    }

    // Gera um nome único para o arquivo não apagar outro com o mesmo nome
    $extensao = pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION);
    $nomeUnico = uniqid() . "." . $extensao;
    $imagemCaminho = $pastaDestino . $nomeUnico;

    // Move o arquivo temporário para a pasta definitiva
    if (!move_uploaded_file($_FILES["imagem"]["tmp_name"], $imagemCaminho)) {
        die("Erro ao salvar o arquivo no servidor.");
    }
}

// 2. Inserir no banco de dados (o quinto parâmetro agora é o caminho do arquivo)
$sql = "INSERT INTO produtos (nome, descricao, preco, estoque, imagem)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $bd->prepare($sql);

$stmt->execute([$nome, $descricao, $preco, $estoque, $imagemCaminho]);

header("Location: produtos.php");
exit;
