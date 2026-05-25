<?php

require_once "config.php";
require_once "funcoes.php";

$usuarios = obterUsuarios();

?>
<?php include "header.php"?>
<main>

    <h1>Lista de Clientes</h1>

    <?php exibirTabelaUsuarios($usuarios); ?>
    <br>
    <a href="cadastrar.php">
    <button class="btn-cadastrar">
        Cadastrar
    </button>
    </a>
</main>

<?php include "rodape.php"; ?>

</body>
</html>

