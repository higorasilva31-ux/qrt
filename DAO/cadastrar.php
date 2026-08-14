<?php

    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Acessando o arquivo de conexão e a classe de conexão ao banco de dados...
    require_once('conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Cadastrar
    class Cadastrar{

        //Métodos de Cadastramento
            //Método de Cadastro do Administrador (ADM)
            public function cadastrarAdm(Conexao $conexao, string $nome, string $dataNascimento, string $cpf, string $tipo, string $email, string $senha, int $codigoEndereco)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into administrador(codigo, nome, dataNascimento, cpf, tipo, email, senha, codigoEndereco)
                    values('', '$nome', '$dataNascimento', '$cpf', '$tipo', '$email', '$senha', '$codigoEndereco')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados do administrador foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar o administrador! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro do Administrador (ADM)

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método do Cadastro da Categoria
            public function cadastrarCategoria(Conexao $conexao, string $nome, string $descricao, int $codigoAdministrador)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into categoria(codigo, nome, descricao, codigoAdministrador)
                    values('', '$nome', '$descricao', '$codigoAdministrador')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados da categoria foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar a categoria! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro da Categoria

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro do Cliente
            public function cadastrarCliente(Conexao $conexao, string $nome, string $cpf, string $dataNascimento, string $telefone, string $tipo, string $email, string $senha, int $codigoEndereco)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into cliente(codigo, nome, cpf, dataNascimento, telefone, tipo, email, senha, codigoEndereco)
                    values('', '$nome', '$cpf', '$dataNascimento', '$telefone', '$tipo', '$email', '$senha', '$codigoEndereco')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados do cliente foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar o cliente! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro do Cliente

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro da Compra
            public function cadastrarCompra(Conexao $conexao, int $quantidadeItem, int $codigoItem, int $codigoFormaPagamento)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into compra(codigo, quantidadeItem, codigoItem, codigoFormaPagamento)
                    values('', '$quantidadeItem', '$codigoItem', '$codigoFormaPagamento')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados da compra foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim da Verificação

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro da compra. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar a compra! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro do Compra

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro do Endereço
            public function cadastrarEndereco(Conexao $conexao, string $endereco, string $cep, int $numero, string $bairro, string $cidade, string $estado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into endereco(codigo, endereco, cep, numero, bairro, cidade, estado)
                    values('', '$endereco', '$cep', '$numero', '$bairro', '$cidade', '$estado')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dadosfoi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados do endereço foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar o endereço! <br><br>$erro";

                }//Fim do try_catch
                
            }//Fim do Método de Cadastro do Endereço

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro do Fabricante
            public function cadastrarFabricante(Conexao $conexao, string $nome, string $cnpj, string $dataFabricacao, string $dataEnvio)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into fabricante(codigo, nome, cnpj, dataFabricacao, dataEnvio)
                    values('', '$nome', '$cnpj', '$dataFabricacao', '$dataEnvio')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados do fabricante foram inseridos com sucesso. O cadastro foi concluído!";
                        
                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar o fabricante! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro do Fabricante

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro da Forma de Pagamento
            public function cadastrarFormaPagamento(Conexao $conexao, string $nome)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into formaPagamento(codigo, nome)
                    values('', '$nome')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados da forma de pagamento foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim da Verificação

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro da forma de pagamento. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar a forma de pagamento! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Forma de Pagamento
            
            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Cadastro do Item
            public function cadastrarItem(Conexao $conexao, string $nome, string $descricao, string $imagem, float $preco, string $dataEnvio, int $codigoAdministrador, int $codigoFabricante)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de inserção dos dados...
                    $sql = "Insert into item(codigo, nome, descricao, 'imagem', preco, dataEnvio, codigoAdministrador, codigoFabricante)
                    values('', '$nome', '$descricao', '$imagem', '$preco', '$dataEnvio', '$codigoAdministrador', '$codigoFabricante')";

                    //Executando o comando de inserção de dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a inserção de dados foi concluída
                    if($result){

                        //Se a inserção de dados for concluída...
                        return "<br><br>Os dados do item foram inseridos com sucesso. O cadastro foi concluído!";

                    }//Fim do if

                    //Se a inserção de dados falhar...
                    return "<br><br>Não foi possível realizar o cadastro. Algo falhou na inserção dos dados!";
                
                }catch(Exception $erro){

                    //Se o cadastro falhar...
                    return "<br><br>Erro! Não foi possível cadastrar o item! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Cadastro do Item
            
        //Fim dos Métodos de Cadastramento
    }//Fim da Classe: Cadastrar

?>