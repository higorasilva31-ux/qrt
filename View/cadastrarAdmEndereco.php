<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View;

    //Iniciando a sessão para armazenar os dados...
    session_start();

    //Incluindo o cabeçalho...
    include('cabecalho.php');

    //Conectando a DAO, Model e os arquivos deles...
    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');
    require_once('../Model/modelAdm.php');
    require_once('../Model/modelEndereco.php');
    
    //Acessando as classes "Conexao" e "Cadastrar" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Cadastrar;

    //Acessando as classes "Adm" e "Endereco" da Model...
    use Projeto\ti23t\Model\Adm;
    use Projeto\ti23t\Model\Endereco;

    //Variáveis
    $conexao = new Conexao();
    $inserir = new Cadastrar();
    $mensagemAdm = "";
    $mensagemEndereco = "";

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Página de Cadastramento do Administrador (ADM) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>
<div class="tela-escura">
    <!-- Conteúdo Principal da Página de Cadastramento do Administrador (MAIN) -->
    <main>

        <!-- Formulário de Informações de Cadastramento do Administrador -->
        <form method="POST" style="width: 20%; margin: 1%"  >

            <!-- Campos de Informações do Administrador -->
            <!-- Campo: Nome do Administrador -->
            <div class="mb-3">
                <label class="form-label">Nome: </label>
                <input type="text" class="form-control" name="nome" id="nome" placeholder="ex: Theodore." >
            </div>

            <!-- Campo: Data de Nascimento do Administrador -->
            <div class="mb-3">
                <label class="form-label">Data de Nascimento: </label>
                <input type="date" class="form-control" name="dataNascimento" id="dataNascimento">
            </div>

            <!-- Campo: CPF do Administrador -->
            <div class="mb-3">
                <label class="form-label">CPF: </label>
                <input type="text" class="form-control" name="cpf" id="cpf" maxlength="14" placeholder="ex: 123.456.789-10." >
            </div>

            <!-- Campo: Tipo de Conta -->
            <div class="mb-3">
                <label  class="form-label">Tipo: </label>
                <input type="text" class="form-control" name="tipo" id="tipo" placeholder="ex: Administrador." >
            </div>

            <!-- Campo: E-mail do Administrador -->
            <div class="mb-3">
                <label  class="form-label">E-mail: </label>
                <input type="email" class="form-control" name="email" id="email" placeholder="ex: theodore@outlook.com" >
                <div id="informacao-email" class="form-text">Nunca compartilharemos seu e-mail com mais ninguém.</div>
            </div>

            <!-- Campo: Senha do Administrador -->
            <div class="mb-3">
                <label  class="form-label">Senha: </label>
                <input type="password" class="form-control" name="senha" id="senha" minlength="10" maxlength="14">
                <div id="carcateres-senha" class="form-text">Máx. 14 caracteres.</div>
            </div>

            <!-- Campo: Endereço do Administrador -->
            <div class="mb-3">
                <label class="form-label">Código do Endereço:</label>
                <input type="int" name= "codigoEndereco" class="form-control" id="codigoEndereco">
            </div>

            <!-- Caixa de Marcação dos Termos e Políticas de Privacidade -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">Li e aceito os Termos e as Políticas de Privacidade.</label>
            </div>

            <!-- Fim dos Campos de Informações do Administrador -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Cadastramento do Administrador -->
            <button type="submit" class="botao-cadastro">Registrar-se
                <?php

                    //Verificando se todos os campos foram preenchidos...
                    if((isset($_POST['nome'])) && (isset($_POST['dataNascimento'])) && (isset($_POST['cpf'])) && (isset($_POST['email'])) && (isset($_POST['codigoEndereco'])))
                    {
                        //Se todos os campos forem preenchidos corretamente...
                        //Coletando e armazenando os dados de cadastro informados...
                        $nome = $_POST['nome'];
                        $dataNascimento = $_POST['dataNascimento'];
                        $cpf = $_POST['cpf'];
                        $email = $_POST['email'];
                        $senha = $_POST['senha'];
                        $codigoEndereco = $_POST['codigoEndereco'];

                        //Inserindo os dados...
                        $mensagemAdm = $inserir->cadastrarAdm($conexao, $nome, $dataNascimento, $cpf, $email, $senha, $codigoEndereco);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Cadastramento do Administrador -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Cadastramento do Administrador -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['nome'])) && (isset($_POST['dataNascimento'])) && (isset($_POST['cpf'])) && (isset($_POST['email'])) && (isset($_POST['senha'])) && (isset($_POST['codigoEndereco'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemAdm;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o cadastro!<br>";

                }//Fim da Verificação dos Campos Preenchidos
            ?>
            <!-- Fim da Exibição do Resultado do Cadastramento do Administrador -->

        </form>
        <!-- Fim do Formulário de Informações de Cadastramento do Administrador -->


        <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
        <!-- Formulário de Informações de Cadastramento do Endereço -->
        <form method="POST" style="width: 20%; margin: 1%">

            <!-- Campos de Informações do Endereço -->
            <!-- Campo: Endereço -->
            <div class="mb-3">
                <label class="form-label">Endereço: </label>
                <input type="text" class="form-control" name="endereco" id="endereco" placeholder="ex: Rua Aldino Pinnotti." >
            </div>

            <!-- Campo: CEP do Endereço -->
            <div class="mb-3">
                <label class="form-label">CEP: </label>
                <input type="float" class="form-control" name="cep" id="cep" minlength="9" maxlength="9" placeholder="ex: 09123-456." >
            </div>

            <!-- Campo: Número do Endereço -->
            <div class="mb-3">
                <label class="form-label">Número: </label>
                <input type="int" class="form-control" name="numero" id="numero" placeholder="ex: 165.">
            </div>

            <!-- Campo: Bairro -->
            <div class="mb-3">
                <label  class="form-label">Bairro: </label>
                <input type="text" class="form-control" name="bairro" id="bairro" placeholder="ex: Paço." >
            </div>

            <!-- Campo: Cidade -->
            <div class="mb-3">
                <label  class="form-label">Cidade: </label>
                <input type="text" class="form-control" name="cidade" id="cidade" placeholder="ex: São Bernardo do Campo." >
            </div>

            <!-- Campo: Senha do Cliente -->
            <div class="mb-3">
                <label  class="form-label">Estado: </label>
                <input type="text" class="form-control" name="estado" id="estado" placeholder="ex: São Paulo.">
            </div>

            <!-- Fim dos Campos de Informações do Endereço -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Cadastramento do Endereço -->
            <button type="submit" class="botao-cadastrar">Cadastrar Endereço
                <?php

                    //Verificando se todos os campos foram preenchidos...
                    if((isset($_POST['endereco'])) && (isset($_POST['cep'])) && (isset($_POST['numero'])) && (isset($_POST['bairro'])) && (isset($_POST['cidade'])) && (isset($_POST['estado'])))
                    {
                        //Se todos os campos forem preenchidos corretamente...
                        //Coletando e armazenando os dados de cadastro informados...
                        $endereco = $_POST['endereco'];
                        $cep = $_POST['cep'];
                        $numero = $_POST['numero'];
                        $bairro = $_POST['bairro'];
                        $cidade = $_POST['cidade'];
                        $estado = $_POST['estado'];

                        //Inserindo os dados...
                        $mensagemEndereco = $inserir->cadastrarEndereco($conexao, $endereco, $cep, $numero, $bairro, $cidade, $estado);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Cadastramento do Endereço -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Cadastramento do Endereço -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['endereco'])) && (isset($_POST['cep'])) && (isset($_POST['numero'])) && (isset($_POST['bairro'])) && (isset($_POST['cidade'])) && (isset($_POST['estado'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemEndereco;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o cadastro!<br>";

                }//Fim da Verificação dos Campos Preenchidos

            ?>
            <!-- Fim da Exibição do Resultado do Cadastramento do Endereço -->

        </form>
        <!-- Fim do Formulário de Informações de Cadastramento do Endereço -->
        
        <!-- Botão de Voltar -->
        <button type="button" href="../index.php" class="btn btn-outline-light">Light</button>
        
    </main>

    </div>
    <!-- Fim do Conteúdo Principal da Página de Cadastramento do Administrador (MAIN) -->
     <?php
     //Incluindo o cabeçalho...
    include('footer.php');

    ?>
</body>
</html>
<!-- Fim da Página de Cadastramento do Administrador (ADM) -->