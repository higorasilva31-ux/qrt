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
    require_once('../DAO/consultar.php');
    require_once('../Model/modelCategoria.php');
    require_once('../Model/modelItem.php');
    require_once('../Model/modelFabricante.php');
    
    //Acessando as classes "Conexao" e "Cadastrar" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Cadastrar;
    use Projeto\ti23t\DAO\Consultar;

    //Acessando as classes "Item" e "Fabricante" da Model...
    use Projeto\ti23t\Model\Item;
    use Projeto\ti23t\Model\Fabricante;

    //Variáveis
    $conexao = new Conexao();
    $inserir = new Cadastrar();
    $consultar = new Consultar();
    $mensagemItem = "";
    $mensagemFabricante = "";
?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->

    <?php
        require_once '../DAO/acesso.php';
        verificarNivel(1); // Só moderadores e admins podem acessar
    ?>

    <!-- Conteúdo Principal da Página de Cadastramento do Item (MAIN) -->
    <main>

        <h1>Cadastrar Item</h1>
        

        <!-- Formulário de Informações de Cadastramento do Item -->
        <form method="POST" style="width: 20%; margin: 1%" >

            <!-- Campo de Informações do Item -->
            <!-- Campo: Nome do Item-->
            <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Nome:</label>
                <input type="text" class="form-control" name="nome" id="nome" placeholder="ex: Funko Pop Akaza #2043">
            </div>

            <!-- Campo: Descrição do Item -->
            <div class="mb-3">
                <label  class="form-label">Descrição: </label>
                <input type="text" class="form-control" name="descricao" id="descricao" placeholder="ex: Funko Pop Akaza #2043" >
            </div>

            <!-- Campo: Preço do Item -->
            <div class="mb-3">
                <label  class="form-label">Preço: </label>
                <input type="float" class="form-control" name="preco" id="preco" placeholder="ex: R$ 390,00" >
            </div>

            <!-- Campo: Código do fabricante do Item -->
            <div class="mb-3">
                <label  class="form-label">Código do Fabricante: </label>
                <input type="int" class="form-control" name="codigoFab" id="codigoFab" placeholder="Fabricante codigo 1" >
            </div>
            
            <!-- Campo: Código do fabricante do Item -->
            <div class="mb-3">
                <label  class="form-label">Código do Administrador: </label>
                <input type="int" class="form-control" name="codigoAdm" id="codigoAdm" placeholder="Administrador Codigo 1" >
            </div>
            
            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Cadastramento do Cliente -->
            <button type="submit" class="btn btn-outline-success">Registrar-se
                <?php

                    //Verificando se todos os campos foram preenchidos...
                    if((isset($_POST['nome'])) && (isset($_POST['preco'])) && (isset($_POST['descricao'])) && (isset($_POST['codigoFab'])) && (isset($_POST['codigoAdm'])))
                    {
                        //Se todos os campos forem preenchidos corretamente...
                        //Coletando e armazenando os dados de cadastro informados...
                        $nome = $_POST['nome'];
                        $descricao = $_POST['descricao'];
                        $preco = $_POST['preco'];
                        $codigoFabricante = $_POST['codigoFab'];
                        $codigoAdministrador = $_POST['codigoAdm'];

                        //Inserindo os dados...
                        $mensagemItem = $inserir->cadastrarItem($conexao, $nome, $preco, $descricao, $codigoFabricante, $codigoAdministrador);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Cadastramento do Item -->
            
            <br><br>
            <h1>Ao cadastrar um item utilize o código de fabrincante da tabela ou cadastre um</h1>
            <h1>E utilize o código do utilizador que está fazendo o cadastro</h1>
                
            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Cadastramento do Item -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['nome'])) && (isset($_POST['preco'])) && (isset($_POST['descricao'])) && (isset($_POST['codigoFab'])) && (isset($_POST['codigoAdm'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemItem;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o cadastro!<br>";

                }//Fim da Verificação dos Campos Preenchidos
            ?>
            <!-- Fim da Exibição do Resultado do Cadastramento do Item -->

            <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
        <!-- Formulário de Informações de Cadastramento do Fabricante -->
        <form method="POST">

            <!-- Campos de Informações do Fabricante -->
            <!-- Campo: Nome do Fabricante -->
            <div class="mb-3">
                <label class="form-label">nome: </label>
                <input type="text" class="form-control" name="nome" id="nome" placeholder="ex: Bandai Namco Ent." >
            </div>

            <!-- Campo: CNPJ do Fabricante -->
            <div class="mb-3">
                <label class="form-label">CNPJ: </label>
                <input type="string" class="form-control" name="cnpj" id="cnpj" minlength="18" maxlength="18" placeholder="ex: 00.000.000/0001-91." >
            </div>

            <!-- Campo: Data de Fabricação -->
            <div class="mb-3">
                <label class="form-label">Data de Fabricação: </label>
                <input type="date" class="form-control" name="dateFab" id="dateFab" placeholder="ex: 11/09/2001">
            </div>

            <!-- Campo: Data de Envio -->
            <div class="mb-3">
                <label class="form-label">Data de Envio: </label>
                <input type="date" class="form-control" name="dateEnv" id="dateEnv" placeholder="ex: 02/09/1945">
            </div>

            <!-- Fim dos Campos de Informações do Fabricante -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Botão de Cadastramento do Fabricante -->
            <button type="submit" class="btn btn-outline-success">Cadastrar Fabricante
                <?php

                    //Verificando se todos os campos foram preenchidos...
                    if((isset($_POST['nome'])) && (isset($_POST['cnpj'])) && (isset($_POST['dateFab'])) && (isset($_POST['dateEnv'])))
                    {
                        //Se todos os campos forem preenchidos corretamente...
                        //Coletando e armazenando os dados de cadastro informados...
                        $nome = $_POST['nome'];
                        $cnpj = $_POST['cnpj'];
                        $dataFabricao = $_POST['dateFab'];
                        $dataEnvio = $_POST['dateEnv'];

                        //Inserindo os dados...
                        $mensagemEndereco = $inserir->cadastrarFabricao($conexao, $nome, $cnpj, $dataFabricao, $dataEnvio);

                    }//Fim da verificação de preenchimento dos campos

                ?>
            </button>
            <!-- Fim do Botão de Cadastramento do Endereço -->

            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Cadastramento do Endereço -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['nome'])) && (isset($_POST['cnpj'])) && (isset($_POST['dateFab'])) && (isset($_POST['dateEnv'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando o cadastro...
                    echo $mensagemFabricante;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar o cadastro!<br>";

                }//Fim da Verificação dos Campos Preenchidos

            ?>
            <!-- Fim da Exibição do Resultado do Cadastramento do Endereço -->

        </form>
    </main>
    
    <?php
    include('footer.php');
    ?>
    
