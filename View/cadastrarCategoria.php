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
    require_once('../Model/modelCategoria.php');
    
    //Acessando as classes "Conexao" e "Cadastrar" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Cadastrar;

    //Acessando as classes "Adm" e "Endereco" da Model...
    use Projeto\ti23t\Model\Categoria;

    //Variáveis
    $conexao = new Conexao();
    $inserir = new Cadastrar();
    $mensagemCategoria = "";

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Página de Cadastramento do Categoria  -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>

    <!-- Conteúdo Principal da Página de Cadastramento do Categoria (MAIN) -->
    <main>

        <!-- Formulário de Informações de Cadastramento do Categoria -->
        <form method="POST" style="width: 20%; margin: 1%">

            <!-- Campos de Informações do Categoria -->
            <!-- Campo: Nome da Categoria -->
            <div class="mb-3">
                <label class="form-label">Nome: </label>
                <input type="text" class="form-control" name="nome" id="nome" maxlength="30" placeholder="ex: Fantasia." >
            </div>

            <!-- Campo: Descrição da Categoria -->
            <div class="mb-3">
                <label class="form-label">Descrição: </label>
                <input type="text" class="form-control" name="descricao" id="descricao" maxlength="200" placeholder="ex: Série One Piece" >
            </div>

            <!-- Campo: Código do Administrador -->
            <div class="mb-3">
                <label  class="form-label">Código do Administrador: </label>
                <input type="int" class="form-control" name="codigoAdm" id="codigoAdm" placeholder="Código do Administrador" >
            </div>

            

            <!-- Fim dos Campos de Informações do Categoria -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Cadastramento do Categoria -->
            <button type="submit" class="botao-cadastro">Cadastrar
                <?php

                    //Verificando se todos os campos foram preenchidos...
                    if((isset($_POST['nome'])) && (isset($_POST['descricao'])) && (isset($_POST['codigoAdm'])))
                    {
                        //Se todos os campos forem preenchidos corretamente...
                        //Coletando e armazenando os dados de cadastro informados...
                        $nome = $_POST['nome'];
                        $descricao = $_POST['descricao'];
                        $codigoAdministrador = $_POST['codigoAdm'];

                        //Inserindo os dados...
                        $mensagemCategoria = $inserir->cadastrarCategoria($conexao, $nome, $descricao, $codigoAdministrador);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Cadastramento do Administrador -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Cadastramento do Administrador -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['nome'])) && (isset($_POST['descricao'])) && (isset($_POST['codigoAdm'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemCategoria
                    
                    ;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o cadastro!<br>";

                }//Fim da Verificação dos Campos Preenchidos
            ?>
            <!-- Fim da Exibição do Resultado do Cadastramento do Administrador -->

        </form>
        <!-- Fim do Formulário de Informações de Cadastramento do Categoria -->

        
        <!-- Botão de Voltar -->
        <a href="../index.php" class="botao-voltar">Voltar</a>
        
    </main>
    <!-- Fim do Conteúdo Principal da Página de Cadastramento do Administrador (MAIN) -->

    <?php
     //Incluindo o cabeçalho...
    include('footer.php');

    ?>
</body>
</html>
<!-- Fim da Página de Cadastramento do Administrador (ADM) -->