<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Compra
    class Compra{
        
        //Variáveis da Entidade Compra
        private int $codigo;
        private int $quantidadeItem;
        private int $codigoCliente;
        private int $codigoItem;
        private int $codigoFormaPagamento;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, int $quantidadeItem, int $codigoCliente,
                                    int $codigoItem, int $codigoFormaPagamento)
        {
            //Instanciando as variáveis...
            $this->codigo               = $codigo;
            $this->quantidadeItem       = $quantidadeItem;
            $this->codigoCliente        = $codigoCliente;
            $this->codigoItem           = $codigoItem;
            $this->codigoFormaPagamento = $codigoFormaPagamento;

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

    }//Fim da Classe: Compra
    
?>