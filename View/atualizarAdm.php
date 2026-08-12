<?php
    //Nome do Projeto
    namespace Projeto\ti23t;

    //Incluindo o cabeçalho...
    include('cabecalho.php');

    //Conectando a DAO, Model e os arquivos deles...
    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');
    require_once('../Model/modelAdm.php');
    require_once('../Model/modelEndereco.php');

    //Acessando as classes "Conexao" e "Cadastrar" da DAO...
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Atualizar;

    //Acessando as classes "Adm" e "Endereco" da Model...
    use Projeto\ti23t\Model\Adm;
    use Projeto\ti23t\Model\Endereco;

    //Variáveis
    $conexao = new Conexao();
    $atualizar = new Atualizar();
    $mensagemAdm = "";
    $mensagemEndereco = "";
?>


<body>

    <!-- Conteúdo Principal da Página de Atualização dos Dados do Administrador -->
    <main>

        <!-- Formulário de Atualização dos Dados do Administrador -->
        <form method="POST" style="width: 20%; margin: 1%">

            <!-- Campos das Informações do Administrador -->
            <!-- Campo: Código do Administrador -->
             <br>
            <label>Código:</label>
            <br>
            <input type="number" name="codigo" id="codigo" placeholder="1"/><br><br>

            <!-- Seleçao do campo para a atualização -->
            <label>Escolha o campo do dado do administrador que você deseja atualizar:</label>
            <br>
            <select name="campo" id="campo">
                
                <!-- Opções -->
                <option value=""></option>
                <option value="nome">Nome</option>
                <option value="dataNascimento">Data de Nascimento</option>
                <option value="cpf">CPF</option>
                <option value="tipo">Tipo</option>
                <option value="email">E-mail</option>
                <option value="senha">Senha</option>
                <option value="codigoEndereco">Código de Endereços</option>

            </select><br><br>
            <!-- Fim da Seleção do campo para a atualização -->

            <!-- Campo para informar o novo dado que será atualizado -->
            <label>Informe o novo dado: </label>
            <br>
            <input type="text" name="dado" id="dado" placeholder="ex: Novo dado"/><br><br>

            <!-- Fim do Campo para informar o novo dado que será atualizado -->

            <!-- Botão de Atualização dos Dados do Administrador -->
            <button type="submit" class="btn btn-outline-success" >Atualizar
                <!-- Executando o método de atualização -->
                <?php

                    //Verificando se o campo de código está vazio...
                    if((isset($_POST['codigo'])) || (isset($_POST['']) || (isset($_POST['dado']))))
                    {
                        //Se o campo de código estiver vazio...
                        echo "Erro! Não é possível atualizar os dados de um administrador sem o preenchimento dos campos!";
                        echo "Por favor, preencha todos os campos para realizar a atualização!";

                    }//Fim da verificação

                    //Verificando se houve alterações em algum dado...
                    if(isset($_POST[''])){

                        //Se o usuário escolher a opção de vazio...
                        echo "Erro! Não foi possível alterar os dados do administrador!";
                        echo "Selecione um campo para realizar a atualização dos dados!";
                    
                    }else{

                        //Se o usuário escolher uma das opções dos tipos de dados...
                        //Coletando o dado...
                        $codigo = $_POST['codigo'];
                        $campo = $_POST['campo'];
                        $novoDado = $_POST['dado'];

                        //Atualizando os dados...
                        $mensagemAdm = $atualizar->atualizarAdm($conexao, $codigo, $campo, $dado);

                    }//Fim da verificação
                ?>
            </button>


            <!-- ------------------------------------------------------------------- -->
            <!-- Exibição do Resultado do Atualizamento dos dados do Administrador -->
            <?php

                //Verificando se todos os campos foram preenchidos...
                if((isset($_POST['codigo'])) && (isset($_POST['campo'])) && (isset($_POST['dado'])))
                {
                    //Se todos os campos foram preenchidos...
                    //Realizando a atualização...
                    echo $mensagemAdm;

                }else{

                    //Se algum ou todos os campos não foi preenchidos...
                    echo "Por favor, preencha todos os campos para realizar a atualização dos dados!<br>";

                }//Fim da Verificação dos Campos Preenchidos

            ?>
            <!-- Fim da Exibição do Resultado do Atualizamento dos dados do Administrador -->

        </form>
        <!-- Fim do Formulário de Atualização dos Dados do Administrador -->

    </main>
    <!-- Fim do Conteúdo Principal da Página de Atualização dos Dados do Administrador -->

    <!-- Botão de Voltar -->
    <button type="button" href="index.php" class="btn btn-outline-danger">Voltar</button>
    
    <!-- Footer (Rodapé) -->
    <?php
        include('footer.php');
    ?>
