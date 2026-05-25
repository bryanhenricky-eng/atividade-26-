<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>


</head>

<body>

    <div class="container">

        <h1>Cadastrar Produto</h1>

        <form action="/cadastro_prod.php" method="POST" enctype="multipart/form-data">

            <div>
                <label for="nome">Nome:</label>
                <input id="nome" name="nome" type="text" required>
            </div>

            <div>
                <label for="descricao">Descrição:</label>
                <input id="descricao" name="descricao" type="text" required>
            </div>

            <div>
                <label for="preco">Preço:</label>
                <input id="preco" min="1" name="preco" type="number" required>
            </div>

            <div>
                <label for="estoque">Estoque:</label>
                <input id="estoque" name="estoque" type="number" required>
            </div>

            <div>
                <label for="imagem">Foto:</label>
                <input type="file" name="imagem" accept="image/*">
            </div>

            <input onclick="validarpreco()" type="submit" value="Cadastrar">

        </form>

    </div>

    <script>
        preco = document.getElementByName('preco')
        function validarpreco(preco){
            if(preco < 0){
                alert('Preço Inválido')
            }
        }
    </script>


</body>
</html>