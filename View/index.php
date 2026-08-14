<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View;

    //Incluindo o cabeçalho...
    include('Includes/cabecalho.php');

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Tela Inicial -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>
</head>
<body>
    
    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- Conteúdo Principal da Tela Inicial (MAIN) -->
    <main>
    <body class="bg-dark text-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="text-center">

            <h1 class="display-3 fw-bold mb-3">
                Ghidorah Comics
            </h1>

            <p class="lead text-secondary mb-5">
                Seu universo de quadrinhos começa aqui.
            </p>

            <h4 class="mb-4">
                Como deseja continuar?
            </h4>

           <div class="d-flex justify-content-center gap-3 mb-3">

    <a href="Publico/loginAdm.php" class="btn btn-light btn-lg px-5">
        Login
    </a>

    <a href="Publico/loginCliente.php" class="btn btn-outline-light btn-lg px-5">
        Cadastro
    </a>

</div>

<div>
    <a href="" class="btn btn-outline-secondary btn-sm px-4">
        Entrar como convidado
    </a>
</div>

        </div>

    </div>

</body>

        
    </main>
    <!-- Fim do Conteúdo Principal da Tela Inicial (MAIN) -->

    <!-- ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- Rodapé (FOOTER) -->
    <?php

        //Incluindo o rodapé (footer)...
        include('Includes/footer.php');

    ?>
    <!-- Fim do Rodapé (FOOTER) -->


</html>
<!-- Fim da Tela Inicial -->