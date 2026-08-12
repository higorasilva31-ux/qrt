<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Endereço
    class Endereco{
        
        //Variáveis da Entidade Endereço
        private int $codigo;
        private string $endereco;
        private string $cep;
        private int $numero;
        private string $bairro;
        private string $cidade;
        private string $estado;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $endereco, string $cep, int $numero,
                                    string $bairro, string $cidade, string $estado)
        {
            //Instanciando as variáveis...
            $this->codigo   = $codigo;
            $this->endereco = $endereco;
            $this->cep      = $cep;
            $this->numero   = $numero;
            $this->bairro   = $bairro;
            $this->cidade   = $cidade;
            $this->estado   = $estado;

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

    }//Fim da Classe: Endereço

?>