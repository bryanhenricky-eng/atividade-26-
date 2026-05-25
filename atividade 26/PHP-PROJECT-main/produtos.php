<?php

require_once "config.php";
require_once "funcoes_prod.php";

$produtos = obterProds();

?>

<?php include "header.php"; ?>

<main>

    <h1>Lista de Clientes</h1>

    <?php exibirProds($produtos); ?>
    <br>
    <a href="cadastrar_prod.php">
    <button class="btn-cadastrar">
        Cadastrar
    </button>
    </a>
</main>

<?php include "rodape.php"; ?>

</body>
</html>
