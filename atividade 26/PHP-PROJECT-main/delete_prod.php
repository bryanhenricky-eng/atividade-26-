<?php

include_once "config.php";

$bd = conexao();

if(isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];

    try {

        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = $bd->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);    
        $stmt->execute();

        if($stmt->rowCount() > 0){

            header("Location: produtos.php");
            exit;

        } else {

            echo "ID não encontrado no banco de dados.";

        }

    } catch(PDOException $e){

        echo "Erro ao deletar: " . $e->getMessage();
    
    }
    
} else {

    echo "ID inválido ou não informado.";
    
}