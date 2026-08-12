<?php

    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Acessando o arquivo de conexão e a classe de conexão ao banco de dados...
    require_once('conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Atualizar
    class Atualizar{

        //Métodos de Atualização de Dados
            //Método de Atualização dos Dados do Administrador (ADM)
            public function atualizarAdm(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update administrador set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados do administrador foram atualizados com sucesso!";

                    }else{

                        //Se a atualização falhar...
                        return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";
                    
                    }//Fim da verificação

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do administrador.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados do Administrador (ADM)

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados da Categoria
            public function atualizarCategoria(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update categoria set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados da categoria foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados da categoria.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados da Categoria

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados do Cliente
            public function atualizarCliente(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update cliente set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados do cliente foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do cliente.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados do Cliente

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados da Compra
            public function atualizarCompra(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update compra set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados da compra foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do compra.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados da Compra

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados do Endereço
            public function atualizarEndereco(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update endereco set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados do endereço foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do endereço.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados do Endereço

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados do Fabricante
            public function atualizarFabricante(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update fabricante set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados do fabricante foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do fabricante.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados do Fabricante

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados da Forma de Pagamento
            public function atualizarFormaPagamento(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update formaPagamento set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados ds forma de pagamento foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados da forma de pagamento.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados da Forma de Pagamento

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Atualização dos Dados do Item
            public function atualizarItem(Conexao $conexao, int $codigo, string $campo, string $dado)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de atualização dos dados...
                    $sql = "update item set $campo = '$dado' where codigo = '$codigo'";

                    //Executando o comando de atualização dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando o MySQL...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a atualização foi concluída ou falhou...
                    if($result){

                        //Se a atualização for bem sucedida...
                        return "<br><br>Os dados do item foram atualizados com sucesso!";

                    }//FIm do if

                    //Se a atualização falhar...
                    return "<br><br>Erro! Não foi possível realizar a atualização dos dados!";

                }catch(Exception $erro){

                    //Se a atualização falhar...
                    echo "Erro! Algo falhou na atualização dos dados do item.";
                    echo "Não foi possível concluir a atualização!<br><br> $erro";

                }//Fim do try_catch

            }//Fim do Método de Atualização dos Dados do Item

        //Fim dos Métodos de Atualização de Dados
    }//Fim da Classe: Atualizar 

?>