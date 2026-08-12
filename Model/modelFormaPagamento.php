<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Forma de Pagamento
    class FormaPagamento{
        
        //Variáveis da Entidade Forma de Pagamento
        private int $codigo;
        private string $nome;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $nome)
        {
            //Instanciando as variáveis...
            $this->codigo = $codigo;
            $this->nome   = $nome;

        }//Fim do Construtor de Instanciamento das Variáveis

        //Métodos GET e SET
        //Método GET (Consulta)
        public function __get(string $dados):mixed
        {
            //Retornando os dados após consultar...
            return $this->$dados;

        }//Fim do Método GET

        //Método SET (Atualização)
        public function __set(string $variavel, string $novoDado):void
        {
            //Atualizando a variável com o novo dado...
            $this->$variavel = $novoDado;

        }//Fim do Método SET

    }//Fim da Classe: Forma de Pagamento

?>