<?php
    
    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Acessando o arquivo de conexão e a classe de conexão ao banco de dados...
    require_once('conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Login
    class Login{

        //Métodos de Login
            //Método de Login do Administrador (ADM)
            public function loginAdm(Conexao $conexao, string $email, string $senha)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Verificando o e-mail e a senha que foram informados...
                    if(($_POST['email'] == $email) && ($_POST['senha'] == $senha))
                    {
                        //Se o e-mail e a senha forem encontrados e estiverem corretos...
                        return 1;

                    }else{

                        //Se o e-mail e/ou a senha estiverem incorretos...
                        return "Erro! E-mail ou senha incorretos!";

                    }//Fim da verificação do e-mail e da senha

                }catch(Exception $erro){

                    //Se algo falhar na realização do login...
                    echo "Erro! Não foi possível fazer login!<br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Login do Administrador (ADM)

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Login do Cliente
            public function loginCliente(Conexao $conexao, string $email, string $senha)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Verificando o e-mail e a senha que foram informados...
                    if(($_POST['email'] == $email) && ($_POST['senha']  == $senha))
                    {
                        //Se o e-mail e a senha forem encontrados e estiverem corretos...
                        return 1;

                    }else{

                        //Se o e-mail e/ou a senha estiverem incorretos...
                        return "Erro! E-mail ou senha incorretos!";

                    }//Fim da verificação do e-mail e da senha

                }catch(Exception $erro){

                    //Se algo falhar na realização do login...
                    echo "Erro! Não foi possível fazer login!<br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Login do Cliente

        //Fim dos Métodos de Login
    }//Fim da Classe: Login

?>