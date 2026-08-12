<?php

    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Acessando o arquivo de conexão e a classe de conexão ao banco de dados...
    require_once('conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Excluir
    class Excluir{
        //Métodos de Exclusão dos Dados
            //Método de Exclusão dos Dados do Administrador (ADM)
            function excluirAdm(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from administrador where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados do administrador foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados do administrador!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados do administrador!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados do Administrador (ADM)

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Categoria
            function excluirCategoria(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from categoria where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados da categoria foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados da categoria!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados da categoria!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados do Categoria

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Cliente
            function excluirCliente(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from cliente where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados do cliente foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados do cliente!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados do cliente!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados do Cliente

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Compra
            function excluirCompra(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from compra where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados da compra foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados da compra!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados da compra!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados do Compra

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Endereço
            function excluirEndereco(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from endereco where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados do endereço foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados do endereço!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados do endereço!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//FIm do Método de Exclusão dos Dados do Endereço

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Fabricante
            function excluirFabricante(Conexao $conexao)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from fabricante where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados do fabricante foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados do fabricante!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados do fabricante!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados do Fabricante
            
            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados da Forma de Pagamento
            function excluirFormaPagamento(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from formaPagamento where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados da forma de pagamento foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados da forma de pagamento!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados da forma de pagamento!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Exclusão dos Dados da Forma de Pagamento
            
            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Exclusão dos Dados do Item
            function excluirItem(Conexao $conexao, int $codigo)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Adicionando o comando de consulta dos dados...
                    $sql = "delete from item where codigo ='$codigo'";

                    //Executando o comando de exclusão dos dados...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Verificando se a exclusão dos dados foi bem sucedida ou não...
                    if($result)
                    {
                        //Se a exclusão dos dados for concluída...
                        return "<br><br>Os dados do item foram excluídos com sucesso!";

                    }//Fim do if

                    return "<br><br>Não foi possível excluir os dados do item!";

                }catch(Exception $erro){

                    //Se algo falhar na exclusão dos dados...
                    echo "Erro! Algo falhou na exclusão dos dados do item!";
                    echo "Não foi possível excluir os dados! <br><br>$erro";

                }//Fim do try_catch
                
            }//Fim do Método de Exclusão dos Dados do Item
            
        //Fim dos Métodos de Exclusão dos Dados
    }//Fim da Classe: Excluir
    
?>