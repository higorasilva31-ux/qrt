<?php
    namespace Projeto\ti23t;
    include('cabecalho.php');
    require_once('../Model/modelItem.php');
    require_once('../DAO/consultar.php');
    require_once('../DAO/conexao.php');
    use Projeto\ti23t\Model\Item;
    use Projeto\ti23t\DAO\Consultar;
    use Projeto\ti23t\DAO\Conexao;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagemItem = "";

?>

<!-- Página de Consultamento dos Dados do Item -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>

    <h1>Consultar Cliente</h1>
    <label>Código: </Label>
    <form method="POST">
    <input type="number" name="codigo" id="codigo"/>
    <button type="submit">Consultar
    <?php
       $resultado = $consultar->consultarCliente($conexao, $_POST['codigo']);
    ?>
    </button>
    <?php echo $resultado; ?>
    <a href="../index.php"><button>Voltar</button></a>
    

    <?php
        require_once('footer.php');
    ?>

</body>
</html>