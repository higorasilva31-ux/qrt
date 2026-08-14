<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View;

    //Iniciando a sessão para armazenar os dados...
    session_start();

    //Incluindo o cabeçalho...
    include('../Includes/cabecalho.php');

    //Conectando a DAO, Model e os arquivos deles...
    require_once('../../DAO/conexao.php');
    require_once('../../DAO/login.php');
    require_once('../../Model/modelCliente.php');

    //Acessando as classes "Conexao" e "Login" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Login;

    //Acessando as classes "Cliente" da Model...
    use Projeto\ti23t\Model\Cliente;

    //Variáveis
    $conexao = new Conexao();
    $logar = new Login();
    $mensagemLogin = "";

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Página de Login do Cliente -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>

    <!-- Conteúdo Principal da Página de Login do Cliente (MAIN) -->
    <main>

        <!-- Formulário de Coleta dos Dados de Login do Cliente -->
        <form method="POST">
            
            <!-- Título, Subtítulo e Descrição -->
            <!-- Campo dos Dados de Login do Cliente -->
            <!-- Campo: E-mail da Conta do Cliente -->
            <div class="mb-3">
                    <label  class="form-label">E-mail: </label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="ex: theodore@outlook.com" >
                    <div id="informacao-email" class="text-light form-text">Nunca compartilharemos seu e-mail com mais ninguém.</div>
            </div>

            <!-- Campo: Senha da Conta do Cliente -->
            <div class="mb-3">
                    <label  class="form-label">Senha: </label>
                    <input type="password" class="form-control" name="senha" id="senha" minlength="10" maxlength="14">
                    <div id="carcateres-senha" class="text-light form-text">Máx. 14 caracteres.</div>
            </div>

            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Acesso à Conta do Cliente -->
             <div class="d-flex justify-content-center gap-3 mb-3">
            <button type="submit" class="btn btn-outline-success">Entrar
                <?php

                    //Verficando se todos os campos foram preenchidos...
                    if((isset($_POST['email'])) && (isset($_POST['senha'])))
                    {
                        //Se todos os campos forem preenchidos...
                        //Coletando e armazenando os dados da conta informados...
                        $email = $_POST['email'];
                        $senha = $_POST['senha'];

                        //Passando os dados pelo banco de dados...
                        $mensagemLogin = $logar->loginCliente($conexao, $email, $senha);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Acesso à Conta do Cliente -->

            </div>
            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado de Acesso à Conta do Cliente -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['email'])) && (isset($_POST['senha'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemLogin;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o Login!<br>";

                }//Fim da Verificação dos Campos Preenchidos

            ?>
            <!-- Fim da Exibição do Resultado de Acesso à Conta do Cliente -->

        </form>
        <!-- Fim do Formulário de Coleta dos Dados de Login do Cliente -->

        <!-- Botão de Voltar -->
        
        <button type="button" href="../index.php" class="btn btn-outline-danger">Voltar</button>

        <?php
     //Incluindo o cabeçalho...
    include('../includes/footer.php');

    ?>
    </main>
    <!-- Fim do Conteúdo Principal da Página de Login do Cliente (MAIN) -->

     
</body>
</html>
<!-- Fim da Página de Login do Cliente -->