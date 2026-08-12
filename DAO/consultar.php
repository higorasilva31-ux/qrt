<?php
    
    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Acessando o arquivo de conexão e a classe de conexão ao banco de dados...
    require_once('conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Consultar
    class Consultar{

        //Métodos de Consulta dos Dados
            //Método de Consulta dos Dados do Administrador (ADM)
            public function consultarAdm(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from administrador where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return "Código: "             .$dados['codigo'].
                                   '<br>Nome: '               .$dados['nome'].
                                   '<br>Data de Nascimento: ' .$dados['dataNascimento'].
                                   '<br>CPF: '                .$dados['cpf'];
                                   '<br>E-mail: '             .$dados['email'].
                                   '<br>Senha: '              .$dados['senha'].
                                   '<br>Código do Endereço: ' .$dados['codigoEndereco'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados do administrador!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados do Administrador (ADM) 

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados da Categoria
            public function consultarCategoria(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from categoria where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return "Código: "                      .$dados['codigo'].
                                   "<br>Nome: "                    .$dados['nome'].
                                   "<br>Descrição: "               .$dados['descricao'].
                                   "<br>Código do Administrador: " .$dados['codigoAdministrador'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados da categoria!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch                

            }//Fim do Método de Consulta dos Dados da Categoria

                //Método de Consulta do Nome da Categoria
                public function consultarNomeCategoria(Conexao $conexao, string $nome)
                {
                    try{

                        //Abrindo a conexão com o banco de dados...
                        $conn = $conexao->conectar();

                        //Adicionando o comando de consulta dos dados...
                        $sql = "select * from categoria";

                        //Executando o comando de atualização dos dados...
                        $result = mysqli_query($conn, $sql);

                        // ------------------------------------------------------------------------------

                        //Consultando os dados no banco de dados...
                        while($dados = mysqli_query($conn, $sql))
                        {
                            //Verificando se o código informado é válido...
                            if($dados['nome'] == $nome)
                            {
                                //Se o código informado for válido e encontrado no banco de dados...
                                //Consultando...
                                return "Código: "    .$dados['codigo'].
                                       "<br>Nome: "  .$dados['nome'];
                                
                            }//Fim da Verificação

                        }//Fim do while
                        
                    }catch(Exception $erro){

                        //Se algo falhar na consulta dos dados...
                        echo "Erro! Algo falhou na consulta do nome da categoria!";
                        echo "Não foi possível consultar o nome da categoria! <br><br>$erro";

                    }//Fim do try_catch                

                }//Fim do Método de Consulta do Nome da Categoria

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados do Cliente
            public function consultarCliente(Conexao $conexao, int $codigo)
            {

                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from cliente where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '                 .$dados['codigo'].
                                   '<br>Nome: '               .$dados['nome'].
                                   '<br>CPF: '                .$dados['cpf'].
                                   '<br>Data de Nascimento: ' .$dados['dataNascimento'].
                                   '<br>Telefone: '           .$dados['telefone'].
                                   '<br>E-mail: '             .$dados['email'].
                                   '<br>Senha: '              .$dados['senha'].
                                   '<br>Código do Endereço: ' .$dados['codigoEndereco'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados do cliente!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados do Cliente

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados da Compra
            public function consultarCompra(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from compra where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '                           .$dados['codigo'].
                                   '<br>Quantidade do Item: '           .$dados['quantidadeItem'].
                                   '<br>Código do Cliente: '            .$dados['codigoCliente'].
                                   '<br>Código do Item: '               .$dados['codigoItem'].
                                   '<br>Código da Forma de Pagamento: ' .$dados['codigoFormaPagamento'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados da compra!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados da Compra

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados do Endereço
            public function consultarEndereco(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from endereco where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '      .$dados['codigo'].
                                   '<br>Endreço: ' .$dados['endereco'].
                                   '<br>CEP: '     .$dados['cep'].
                                   '<br>Número: '  .$dados['numero'].
                                   '<br>Bairro: '  .$dados['bairro'].
                                   '<br>Cidade: '  .$dados['cidade'].
                                   '<br>Estado: '  .$dados['estado'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados do endereço!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados do Endereço

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados do Fabricante
            public function consultarFabricante(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from fabricante where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '                 .$dados['codigo'].
                                   '<br>Nome: '               .$dados['nome'].
                                   '<br>CNPJ: '               .$dados['cnpj'].
                                   '<br>Data de Fabricação: ' .$dados['dataFabricacao'].
                                   '>br>Data de Envio: '      .$dados['dataEnvio'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados do fabricante!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados do Fabricante

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados da Forma de Pagamento
            public function consultarFormaPagamento(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from formaPagamento where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '   .$dados['codigo'].
                                   '<br>Nome: ' .$dados['nome'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados da forma de pagamento!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados da Forma de Pagamento
            
            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Consulta dos Dados do Item
            public function consultarItem(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "select * from item where codigo ='$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_query($conn, $sql))
                    {
                        //Verificando se o código informado é válido...
                        if($dados['codigo'] == $codigo)
                        {
                            //Se o código informado for válido e encontrado no banco de dados...
                            //Consultando...
                            return 'Código: '                      .$dados['codigo'].
                                   '<br>Nome: '                    .$dados['nome'].
                                   '<br>Descrição: '               .$dados['descricao'].
                                   '<br>Preço: '                   .$dados['preco'].
                                   '<br>Código do Administrador: ' .$dados['codigoAdministrador'].
                                   '<br>Código do Fabricante: '    .$dados['codigoFabricante'];
                               
                        }//Fim da Verificação

                    }//Fim do while
                    
                }catch(Exception $erro){

                    //Se algo falhar na consulta dos dados...
                    echo "Erro! Algo falhou na consulta dos dados do item!";
                    echo "Não foi possível consultar os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Consulta dos Dados do Item

        //Fim dos Métodos de Consulta dos Dados
    }//Fim da Classe: Consultar
    
?>