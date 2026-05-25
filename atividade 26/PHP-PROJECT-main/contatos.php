<?php
require_once "config.php";
require_once "funcoes.php";

$contatos = obterUsuarios();

?>

<?php include "header.php"; ?>

<main>

    <h1>Lista de Contatos</h1>

    <?php exibirTabelaContatos($contatos); ?>
    <br>
    <a href="cadastrar.php">
    <button class="btn-cadastrar">
        Cadastrar
    </button>
    </a>
</main>
<?php include "rodape.php"; ?>