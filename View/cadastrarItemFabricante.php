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
<!-- Página de Cadastramento do Item -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guidorah Comics</title>
</head>

<body>
    <!-- Conteúdo Principal da Página de Cadastramento do Cliente (MAIN) -->
    <main>

        <h1>Cadastrar Item</h1>
        

        <!-- Formulário de Informações de Cadastramento do Cliente -->
        <form method="POST" style="width: 20%; margin: 1%" >

            <!-- Campo de Informações do Item -->
            <!-- Campo: Nome do Item-->
            <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Nome:</label>
  <input type="email" class="form-control" name="nome" id="nome" placeholder="ex: Funko Pop Akaza #2043">
</div>

            <!-- Campo: Descrição do Item -->
            <div class="mb-3">
                <label  class="form-label">Descrição: </label>
                <input type="text" class="form-control" name="descricao" id="descricao" placeholder="ex: Funko Pop Akaza #2043" >
            </div>

            <!-- Campo: Preço do Item -->
            <div class="mb-3">
                <label  class="form-label">Preço: </label>
                <input type="text" class="form-control" name="preco" id="preco" placeholder="ex: R$ 390,00" >
            </div>
            

            
            

        </form>
    </main>
    
    <?php
    include('footer.php');
    ?>
    
</body>
</html>
<!-- Fim da Página de Cadastramento do Item -->