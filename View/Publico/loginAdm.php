<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View\Publico;

    //Iniciando a sessão para armazenar os dados...
    session_start();

    //Incluindo o cabeçalho...
    include('../Includes/cabecalho.php');

    //Conectando a DAO, Model e os arquivos deles...
    require_once('../../DAO/conexao.php');
    require_once('../../DAO/login.php');
    require_once('../../Model/modelAdm.php');

    //Acessando as classes "Conexao" e "Login" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Login;

    //Acessando as classes "Adm" da Model...
    use Projeto\ti23t\Model\Adm;

    //Variáveis
    $conexao = new Conexao();
    $logar = new Login();
    $mensagemLogin = "";

?>

<!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
<!-- Página de Login do Administrador (ADM) -->


    <!-- Conteúdo Principal da Página de Login do Cliente (MAIN) -->
    <main>

        <!-- Formulário de Coleta dos Dados de Login do Cliente -->
        <form method="POST">
            
            <!-- Título, Subtítulo e Descrição -->

            <!-- Área de Login do Cliente -->
                <!-- Campo dos Dados de Login do Cliente -->
                <!-- Campo: E-mail da Conta do Cliente -->
                <div class="mb-3">
                        <label  class="form-label">E-mail: </label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="ex: theodore@outlook.com" >
                        <div id="informacao-email" class="form-text text-light">Nunca compartilharemos seu e-mail com mais ninguém.</div>
                </div>

                <!-- Campo: Senha da Conta do Cliente -->
                <div class="mb-3 ">
                        <label  class="form-label">Senha: </label>
                        <input type="password" class="form-control" name="senha" id="senha" minlength="10" maxlength="14">
                        <div id="carcateres-senha" class="text-light form-text">Máx. 14 caracteres.</div>
                </div>

                <!-- ------------------------------------------------------------------- -->
                <!-- Botão de Acesso à Conta do Cliente -->
                <div class="d-flex justify-content-center gap-3 mb-3">
                <button type="submit" class="btn btn-outline-success btn-lg px-5">Entrar
                    <?php

                        //Verficando se todos os campos foram preenchidos...
                        if((isset($_POST['email'])) && (isset($_POST['senha'])))
                        {
                            //Se todos os campos forem preenchidos...
                            //Coletando e armazenando os dados da conta informados...
                            $email = $_POST['email'];
                            $senha = $_POST['senha'];

                            //Passando os dados pelo banco de dados...
                            $mensagemLogin = $logar->loginAdm($conexao, $email, $senha);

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

            <!-- Fim da Área de Login do Cliente -->

        </form>
        <!-- Fim do Formulário de Coleta dos Dados de Login do Cliente -->

    </main>
    <!-- Fim do Conteúdo Principal da Página de Login do Cliente (MAIN) -->

    <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- Rodapé (FOOTER) -->
    <?php

        //Incluindo o rodapé (footer)...
        include('../Includes/footer.php');

    ?>
    <!-- Fim do Rodapé (FOOTER) -->
