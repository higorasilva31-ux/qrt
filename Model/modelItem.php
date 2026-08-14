<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Item
    class Item{
        
        //Variáveis da Entidade Item
        private int $codigo;
        private string $nome;
        private string $descricao;
        private string $imagem;
        private float $preco;
        private int $codigoAdministrador;
        private int $codigoFabricante;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $nome, string $descricao,
                                    float $preco, int $codigoAdministrador, int $codigoFabricante)
        {
            //Instanciando as variáveis...
            $this->codigo              = $codigo;
            $this->nome                = $nome;
            $this->descricao           = $descricao;
            $this->imagem = $imagem;
            $this->preco               = $preco;
            $this->codigoAdministrador = $codigoAdministrador;
            $this->codigoFabricante    = $codigoFabricante;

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

    }//Fim da Classe: Item

?>