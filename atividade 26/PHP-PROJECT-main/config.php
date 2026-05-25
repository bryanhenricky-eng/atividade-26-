<?php

function conexao() {

    $host = "localhost";
    $dbname = "agenda";
    $usuario = "root";
    $senha = "";

    try {

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8",
            $usuario,
            $senha
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;

    } catch(PDOException $e) {

        die("Erro na conexão: " . $e->getMessage());
    }
}

/*PDO::ERRMODE_SILENT 
Define o código de erro para inspeção manual (via errorCode() e errorInfo()), sem interromper o script.
Legados ou quando você lida manualmente com cada retorno de query.
*/

/*PDO::ERRMODE_EXCEPTION
Lança um PDOException e interrompe o fluxo do script.
Recomendado (padrão desde o PHP 8.0) para uso com try/catch.
*/