<?php

include_once 'config.php';

function obterUsuarios(): array {

    $bd = conexao();

    $sql = "SELECT * FROM usuarios";

    $stmt = $bd->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function exibirTabelaUsuarios(array $usuarios): void {

    echo "<table>";

    echo "
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Número</th>
            <th>CPF</th>
            <th>Endereço</th>
            <th></th>
            <th></th>
        </tr>
    ";

    foreach($usuarios as $usuario) {

        echo "
            <tr>
                <td>{$usuario['id']}</td>
                <td>{$usuario['nome']}</td>
                <td>{$usuario['email']}</td>
                <td>{$usuario['numero']}</td>
                <td>{$usuario['cpf']}</td>
                <td>{$usuario['endereco']}</td>


                <td>
                    <form action='delete.php' method='GET'>
            
                        <input 
                            type='hidden' 
                            name='id' 
                            value='{$usuario['id']}'
                        >
            
                        <button 
                            type='submit'
                            class='btn-excluir'
                            onclick=\"return confirm('Tem certeza que deseja excluir?');\"
                        >
                            Excluir
                        </button>
            
                    </form>
                </td>
                <td>
                    <form action='edit.php' method='GET'>
            
                        <input 
                            type='hidden' 
                            name='id' 
                            value='{$usuario['id']}'
                        >
            
                        <button 
                            type='submit'
                            class='btn-editar'
                            onclick=\"return confirm('Tem certeza que deseja editar?');\"
                        >
                            Editar
                        </button>
            
                    </form>
                </td>
            </tr>
        ";
    }
    
    echo "</table>";
}

function exibirTabelaContatos(array $contatos): void {

    echo "<table>";

    echo "
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Número</th>
            <th></th>
            <th></th>
        </tr>
    ";

    foreach($contatos as $contato) {

        echo "
            <tr>
                <td>{$contato['id']}</td>
                <td>{$contato['nome']}</td>
                <td>{$contato['email']}</td>
                <td>{$contato['numero']}</td>

                <td>
                    <form action='delete.php' method='GET'>
            
                        <input 
                            type='hidden' 
                            name='id' 
                            value='{$contato['id']}'
                        >
            
                        <button 
                            type='submit'
                            class='btn-excluir'
                            onclick=\"return confirm('Tem certeza que deseja excluir?');\"
                        >
                            Excluir
                        </button>
            
                    </form>
                </td>
            </tr>
        ";
    }
    
    echo "</table>";
}