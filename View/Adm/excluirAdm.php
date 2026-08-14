<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View;

    //Iniciando a sessão para armazenar os dados...
    session_start();

    //Incluindo o cabeçalho...
    include('cabecalho.php');

    //Conectando a DAO, Model e os arquivos deles...
    require_once('../DAO/conexao.php');
    require_once('../DAO/excluir.php');
    require_once('../Model/modelAdm.php');
    
    //Acessando as classes "Conexao" e "Excluir" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Excluir;

    //Acessando a classe "Adm" da Model...
    use Projeto\ti23t\Model\Adm;

    //Variáveis
    $conexao = new Conexao();
    $excluir = new Excluir();
    $mensagemAdm = "";

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Página de Exclusão dos Dados do Administrador -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>
    <!-- Título da Página -->
    <h1>Excluir Conta do Administrador</h1>

    <!-- Solicitando o código administrador para a exclusão -->
    <span>Informe o código do administrador que deseja excluir:</span>

</body>
</html>
<!-- Fim da Página de Exclusão dos Dados do Administrator -->