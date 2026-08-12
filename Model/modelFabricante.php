<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Fabricante
    class Fabricante{
        
        //Variáveis da Entidade Fabricante
        private int $codigo;
        private string $nome;
        private string $cnpj;
        private string $dataFabricacao;
        private string $dataEnvio;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $nome, string $cnpj,
                                    string $dataFabricacao, string $dataEnvio)
        {
            //Instanciando as variáveis...
            $this->codigo = $codigo;
            $this->nome   = $nome;
            $this->cnpj = $cnpj;
            $this->dataFabricacao = $dataFabricacao;
            $this->dataEnvio = $dataEnvio;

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

    }//Fim da Classe: Fabricante

?>