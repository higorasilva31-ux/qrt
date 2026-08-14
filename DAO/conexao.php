<?php

    //Nome do Projeto
    namespace Projeto\ti23t\DAO;

    //Classe de Conexão ao Banco de Dados...
    class Conexao{

        //Método de Conexão
        public function conectar()
        {
            try{

                //Acessando o Banco de Dados...
                $conn = mysqli_connect('localhost', 'root', '', 'ghidorahComics');

                //Validando a conexão...
                if($conn){

                    //Se a conexão ao MySQL funcionar...
                    echo "O banco de dados foi conectado com sucesso!";
                    return $conn;

                }else{

                    //Se a conexão ao MySQL falhar...
                    echo "Erro! A conexão falhou.";
                    echo "Tente novamente mais tarde.";

                }//Fim da validação da conexão...

            }catch(Exception $erro){

                //Se o acesso ao Banco de Dados falhar...
                echo "Erro! A conexão com o banco de dados falhou!<br><br>$erro";

            }//Fim do try_catch

        }//Fim do Método de Conexão

    }//Fim da Classe e Conexão ao Banco de Dados...

?>