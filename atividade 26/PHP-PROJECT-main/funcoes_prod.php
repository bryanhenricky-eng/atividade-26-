<?php

include_once "config.php";

function obterProds(): array {
    $bd = conexao();

    $sql = "SELECT * FROM produtos";

    $stmt = $bd->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function exibirProds(array $produtos): void {
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Imagem</th>
            <th>Ações</th>
        </tr>

        <?php foreach($produtos as $produto): 
            // Formata o preço para o padrão brasileiro
            $precoFormatado = "R$ " . number_format($produto['preco'], 2, ',', '.');
            $idProd = $produto['id'];
        ?>
            <tr>
                <td><?php echo $idProd; ?></td>
                <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                <td><?php echo $precoFormatado; ?></td>
                <td><?php echo $produto['estoque']; ?></td>
                
                <td>
                    <?php if (!empty($produto['imagem']) && file_exists($produto['imagem'])): ?>
                        <img src="<?php echo $produto['imagem']; ?>" alt="Imagem" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                    <?php else: ?>
                        <span style="font-size: 11px; color: #999; font-style: italic;">Sem foto</span>
                    <?php endif; ?>
                </td>

                <td>
                    <div style="display: flex; gap: 8px;">
                        <!-- Formulário de Editar -->
                        <form action="edit_prod.php" method="GET" style="margin:0;">
                            <!-- Aqui o PHP imprime diretamente o número puro dentro do HTML -->
                            <input type="hidden" name="id" value="<?php echo $idProd; ?>">
                            <button 
                                type="submit"
                                class="btn-editar"
                                onclick="return confirm('Tem certeza que deseja editar?');"
                            >
                                Editar
                            </button>
                        </form>

                        <!-- Formulário de Excluir -->
                        <form action="delete_prod.php" method="GET" style="margin:0;">
                            <input type="hidden" name="id" value="<?php echo $idProd; ?>">
                            <button 
                                type="submit"
                                class="btn-excluir"
                                onclick="return confirm('Tem certeza que deseja excluir?');"
                            >
                                Excluir
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
}



