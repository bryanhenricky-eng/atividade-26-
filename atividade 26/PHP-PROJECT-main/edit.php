<?php

include_once 'config.php';

$bd = conexao();

$usuario = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

        $id = $_GET['id'];

        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $bd->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    }

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $numero = $_POST['numero'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];

    $sql = "UPDATE usuarios 
            SET nome = :nome,
                email = :email,
                numero = :numero,
                cpf = :cpf,
                endereco = :endereco
            WHERE id = :id";

    $stmt = $bd->prepare($sql);

    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':numero', $numero);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':endereco', $endereco);

    $stmt->execute();

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>

<style>

body{
    font-family: Arial;
    background: #f4f4f4;
}

form{
    width: 300px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

input{
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
}

button{
    width: 100%;
    padding: 10px;
    background: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

button:hover{
    background: #45a049;
}

</style>

</head>
<body>

<form method="POST">

    <input 
        type="hidden" 
        name="id"
        value="<?php echo $usuario['id']; ?>"
    >

    <input 
        type="text" 
        name="nome"
        value="<?php echo $usuario['nome'] ?? ''; ?>"
        placeholder="Nome"
    >

    <input 
        type="email" 
        name="email"
        value="<?php echo $usuario['email'] ?? ''; ?>"
        placeholder="Email"
    >

    <input 
        type="text" 
        name="numero"
        value="<?php echo $usuario['numero'] ?? ''; ?>"
        placeholder="Número"
    >

    <input 
        type="text"
        id="cpf"
        name="cpf"
        maxlength="14"
        placeholder="000.000.000-00"
    >
    <input 
        type="text" 
        name="endereco"
        value="<?php echo $usuario['endereco'] ?? ''; ?>"
        placeholder="Endereço"
    >

    <button type="submit">
        Atualizar
    </button>


</form>
<script>

function validarCPF(cpf){

cpf = cpf.replace(/\D/g, '');

if(cpf.length !== 11) return false;

if(/^(\d)\1+$/.test(cpf)) return false;

let soma = 0;
let resto;

for(let i = 1; i <= 9; i++){
    soma += parseInt(cpf.substring(i-1, i)) * (11 - i);
}

resto = (soma * 10) % 11;

if(resto === 10 || resto === 11){
    resto = 0;
}

if(resto !== parseInt(cpf.substring(9, 10))){
    return false;
}

soma = 0;

for(let i = 1; i <= 10; i++){
    soma += parseInt(cpf.substring(i-1, i)) * (12 - i);
}

resto = (soma * 10) % 11;

if(resto === 10 || resto === 11){
    resto = 0;
}

if(resto !== parseInt(cpf.substring(10, 11))){
    return false;
}

return true;
}

document.querySelector('form').addEventListener('submit', function(e){

const cpf = cpfInput.value;

if(!validarCPF(cpf)){

    alert('CPF inválido!');
    e.preventDefault();

}

});

</script>

</body>
</html>