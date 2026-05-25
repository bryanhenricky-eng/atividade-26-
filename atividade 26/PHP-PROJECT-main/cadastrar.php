<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #141e30, #243b55);
            padding: 20px;
        }

        .container{
            width: 100%;
            max-width: 450px;

            background: rgba(255,255,255,0.08);

            backdrop-filter: blur(10px);

            border-radius: 20px;

            padding: 35px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.4);

            border: 1px solid rgba(255,255,255,0.1);
        }

        h1{
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 32px;
        }

        form{
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .input-group{
            display: flex;
            flex-direction: column;
        }

        label{
            color: #e2e8f0;
            margin-bottom: 7px;
            font-size: 15px;
        }

        input{
            padding: 14px;

            border: none;
            border-radius: 12px;

            outline: none;

            background: rgba(255,255,255,0.12);

            color: white;

            transition: 0.3s;
        }

        input:focus{
            border: 2px solid #38bdf8;

            background: rgba(255,255,255,0.18);

            transform: scale(1.02);
        }

        input::placeholder{
            color: #cbd5e1;
        }

        input[type="submit"]{
            margin-top: 10px;

            background: linear-gradient(135deg, #00c6ff, #0072ff);

            color: white;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        input[type="submit"]:hover{
            transform: translateY(-3px);

            box-shadow: 0 8px 20px rgba(0,114,255,0.5);
        }

    </style>
</head>

<body>
    
    <div class="container">

        <h1>Cadastrar</h1>

        <form action="/cadastro.php" method="POST">

            <div class="input-group">
                <label for="nome">Nome:</label>
                <input id="nome" name="nome" type="text" required>
            </div>

            <div class="input-group">
                <label for="email">Email:</label>
                <input id="email" name="email" type="email" required>
            </div>

            <div class="input-group">
                <label for="numero">Número:</label>
                <input id="numero" name="numero" type="text" required>
            </div>

            <div class="input-group">
                <label for="cpf">CPF:</label>

                <input 
                    type="text"
                    id="cpf"
                    name="cpf"
                    maxlength="14"
                    placeholder="000.000.000-00"
                >
            </div>

            <div class="input-group">
                <label for="endereco">Endereço:</label>
                <input id="endereco" name="endereco" type="text" required>
            </div>

            <input type="submit" value="Cadastrar">

        </form>

    </div>

</body>
</html>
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

