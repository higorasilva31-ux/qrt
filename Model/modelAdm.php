<?php

    //Nome do Projeto
    namespace Projeto\ti23t\Model;

    //----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    //Classe: Administrador (ADM)
    class Adm{
        
        //Variáveis da Entidade Administrador (ADM)
        private int $codigo;
        private string $nome;
        private string $dataNascimento;
        private string $cpf;
        private string $tipo;
        private string $email;
        private string $senha;
        private int $codigoEndereco;

        //Construtor de Instanciamento das Variáveis
        public function __construct(int $codigo, string $nome, string $dataNascimento, string $cpf,
                                    string $tipo, string $email, string $senha, int $codigoEndereco)
        {
            //Instanciando as variáveis...
            $this->codigo         = $codigo;
            $this->nome           = $nome;
            $this->dataNascimento = $dataNascimento;
            $this->cpf            = $cpf;
            $this->tipo           = $tipo;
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
        
    }//Fim da Classe: Administrador (ADM)

?>