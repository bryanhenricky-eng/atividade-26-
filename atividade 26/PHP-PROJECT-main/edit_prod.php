<?php
include_once 'config.php';
$bd = conexao();

// 1. Identificar o ID independente se veio por GET (abrir a página) ou POST (salvar o formulário)
$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'>Erro: ID do produto não foi informado!</div>");
}

// 2. SE O USUÁRIO CLICOU EM SALVAR (MÉTODO POST), PROCESSA A ATUALIZAÇÃO PRIMEIRO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];
    $estoque = $_POST["estoque"];

    // Buscar a imagem atual para não perdê-la
    $sqlBuscaImg = "SELECT imagem FROM produtos WHERE id = ?";
    $stmtBuscaImg = $bd->prepare($sqlBuscaImg);
    $stmtBuscaImg->execute([$id]);
    $prodAtual = $stmtBuscaImg->fetch(PDO::FETCH_ASSOC);
    $imagemCaminho = $prodAtual['imagem'] ?? null;

    // Verificar se enviou uma nova imagem
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
        $pastaDestino = "uploads/";
        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0755, true);
        }

        // Apaga a foto antiga do servidor se ela existir
        if ($imagemCaminho && file_exists($imagemCaminho)) {
            unlink($imagemCaminho);
        }

        // Salva a nova foto
        $extensao = pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION);
        $nomeUnico = uniqid() . "." . $extensao;
        $imagemCaminho = $pastaDestino . $nomeUnico;
        move_uploaded_file($_FILES["imagem"]["tmp_name"], $imagemCaminho);
    }

    // Executa a atualização no banco de dados
    $sqlUpdate = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?";
    $stmtUpdate = $bd->prepare($sqlUpdate);
    $stmtUpdate->execute([$nome, $descricao, $preco, $estoque, $imagemCaminho, $id]);

    // Redireciona de volta para a lista após salvar
    header("Location: produtos.php");
    exit;
}

// 3. BUSCAR OS DADOS DO PRODUTO PARA EXIBIR NO FORMULÁRIO (MÉTODO GET)
$sqlBusca = "SELECT * FROM produtos WHERE id = ?";
$stmtBusca = $bd->prepare($sqlBusca);
$stmtBusca->execute([$id]);
$produto = $stmtBusca->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'>Erro: Produto com ID $id não foi encontrado no banco de dados.</div>");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24 rgba(0,0,0,0.08);
        }
        h2 {
            margin-bottom: 24px;
            color: #2c3e50;
            font-size: 24px;
            text-align: center;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd1d9;
            border-radius: 6px;
            font-size: 15px;
            background-color: #fdfdfd;
            transition: all 0.3s ease;
        }
        input:focus, textarea:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.15);
            outline: none;
            background-color: #fff;
        }
        textarea {
            resize: vertical;
            height: 80px;
        }
        .row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .preview-box {
            background: #f8f9fa;
            border: 1px dashed #ccc;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            margin-top: 5px;
        }
        .preview-box img {
            max-width: 120px;
            max-height: 120px;
            border-radius: 6px;
            object-fit: cover;
        }
        .no-image {
            font-size: 13px;
            color: #777;
            font-style: italic;
        }
        input[type="file"] {
            display: block;
            margin-top: 5px;
            font-size: 14px;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s ease;
        }
        .btn-submit:hover {
            background-color: #357abd;
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #777;
            text-decoration: none;
        }
        .btn-back:hover {
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Produto</h2>
    
    <form action="edit_prod.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($produto['id']); ?>">

        <div class="form-group">
            <label for="nome">Nome do Produto</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($produto['descricao']); ?></textarea>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label for="preco">Preço (R$)</label>
                <input type="number" id="preco" step="0.01" name="preco" value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
            </div>

            <div class="form-group">
                <label for="estoque">Estoque</label>
                <input type="number" id="estoque" name="estoque" value="<?php echo htmlspecialchars($produto['estoque']); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Foto Atual</label>
            <div class="preview-box">
                <?php if (!empty($produto['imagem']) && file_exists($produto['imagem'])): ?>
                    <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" alt="Imagem atual">
                <?php else: ?>
                    <span class="no-image">Nenhuma imagem cadastrada atualmente.</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="imagem">Substituir Imagem (Opcional)</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
        </div>

        <button type="submit" class="btn-submit">Salvar Alterações</button>
        
        <a href="produtos.php" class="btn-back">Voltar para a Lista</a>
    </form>
</div>

</body>
</html>
