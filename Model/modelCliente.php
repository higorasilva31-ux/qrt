<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Cliente
    class Cliente{

        //Variáveis da Entidade Cliente
        private int $codigo;
        private string $nome;
        private string $cpf;
        private string $dataNascimento;
        private string $telefone;
        private string $tipo;
        private string $email;
        private string $senha;
        private int $codigoEndereco;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $nome, string $cpf, string $dataNascimento, string $telefone,
                                    string $tipo, string $email, string $senha, int $codigoEndereco)
        {
            //Instanciando as variáveis...
            $this->codigo         = $codigo;
            $this->nome           = $nome;
            $this->cpf            = $cpf;
            $this->dataNascimento = $dataNascimento;
            $this->telefone       = $telefone;
            $this->email          = $email;
            $this->senha          = $senha;
            $this->codigoEndereco = $codigoEndereco;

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

    }//Fim da Classe: Cliente
    
?>