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
            public function loginAdm(Conexao $conexao, string $tipo, string $email, string $senha)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Consultando o e-mail informado do administrador...
                    $sql = "select * from administrador where email ='$email'";

                    //Executando o comando de consulta dos dados para realizar o login...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_fetch_Array($result))
                    {
                        //Verificando se os dados informados são válidos e compatíveis com os dados do administrador...
                        if(($dados['tipo'] == $tipo) && ($dados['email'] == $email) && ($dados['senha'] == $senha))
                        {

                            //Se os dados estiverem corretos e forem compativéis com os que foram cadastrados no banco de dados...
                            return "Login realizado com sucesso! <br>Bem vindo!";

                        }else{

                            //Se algum dado estiver incorreto...
                            return "Erro! E-mail ou senha incorretos!";

                        }//Fim da verificação

                    }//Fim do while

                }catch(Exception $erro){

                    //Se o login falhar...
                    return "Erro! Não foi possível realizar o login. Tente novamente mais tarde! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Login do Administrador (ADM)

            // -----------------------------------------------------------------------------------------------------------------------------------------------------
            //Método de Login do Cliente
            public function loginCliente(Conexao $conexao, string $tipo, string $email, string $senha)
            {
                try{

                    //Abrindo a conexão com o banco de dados...
                    $conn = $conexao->conectar();

                    //Consultando o e-mail informado do cliente...
                    $sql = "select * from cliente where email ='$email'";

                    //Executando o comando de consulta dos dados para realizar o login...
                    $result = mysqli_query($conn, $sql);

                    //Fechando a conexão com o banco de dados...
                    mysqli_close($conn);

                    // ------------------------------------------------------------------------------

                    //Consultando os dados no banco de dados...
                    while($dados = mysqli_fetch_Array($result))
                    {
                        //Verificando se os dados informados são válidos e compatíveis com os dados do cliente...
                        if(($dados['tipo'] == $tipo) && ($dados['email'] == $email) && ($dados['senha'] == $senha))
                        {

                            //Se os dados estiverem corretos e forem compativéis com os que foram cadastrados no banco de dados...
                            return "Login realizado com sucesso! <br>Bem vindo!";

                        }else{

                            //Se algum dado estiver incorreto...
                            return "Erro! E-mail ou senha incorretos!";
                            
                        }//Fim da verificação

                    }//Fim do while

                }catch(Exception $erro){

                    //Se o login falhar...
                    return "Erro! Não foi possível realizar o login. Tente novamente mais tarde! <br><br>$erro";

                }//Fim do try_catch

            }//Fim do Método de Login do Administrador (ADM)


        //Fim dos Métodos de Login
    }//Fim da Classe: Login

?>