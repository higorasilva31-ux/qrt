<?php

  //Nome do Projeto
  namespace Projeto\ti23t\Includes;

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Cabeçalho do Modo Escuro -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghidorah Comics</title>

    <!-- Links de Conexão com CSS -->
      <link rel="icon" type="image/png" href="../Imagens/Icones/Logotipo_Ghidorah_Comics_ICO.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="../../CSS/style.css">
  <link href="../../Imagens/Logotipo/Logotipo_Ghidorah_Comics_ICO.ico" rel="icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

</head>
<body class="bg-black text-light ">
    <header style="margin-bottom: 125px;">
   <nav class="navbar navbar-dark bg-black fixed-top">
  <div class="container-fluid">
     <a class="navbar-brand" href="index.php">
      <img src="../Imagens/Logotipos/Logotipo_Ghidorah_Comics.png" alt="Logo" width="10%" class="d-inline-block align-text-top">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Ghidorah comics</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Cadastrar</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#">Produtos</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Opções</a>

            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="cadastrarItemFabricante.php">Cadastro</a></li>
              <li><a class="dropdown-item" href="">Consultar</a></li>
              <li><a class="dropdown-item" href="">Atualizar</a></li>
              <li><a class="dropdown-item" href="">Excluir</a></li>
              
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Ajuda</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Temas</a>

            <ul class="dropdown-menu dropdown-menu-dark">

              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="cabecalho.php">Escuro</a></li>
              <li><a class="dropdown-item" href="cabecalhoClaro.php">Claro</a></li>
              <li><a class="dropdown-item" href="#">Ajuda</a></li>
            </ul>
          </li>
        </ul>

        <form class="d-flex mt-3" role="search">
          <input class="form-control me-2" type="search" placeholder="Pesquisar" aria-label="Pesquisar">
          <button class="btn btn-success" type="submit">Pesquisar</button>
        </form>
      </div>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</header>
<!-- Fim do Cabeçalho do Modo Escuro -->