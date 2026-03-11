<?php 
    namespace Projeto\model; //Determinando local do arquivo Pessoa

    class Pessoa{
        //public - todo mundo visualiza
        //protected - Familia visualiza (herança)
        //private - apenas a classe mãe visualiza

        private int     $codigo; // Tipo de variável
        private string  $nome;
        private float   $cpf;
        private string  $telefone;
        private string  $endereco;
        private boolean $status; // true or false

        //Primeiro método de qualquer clase
        public function __construct(){
            $this -> codigo   = 0;//instanciando
            $this -> nome     = "";
            $this -> cpf      = 0;
            $this -> telefone = "";
            $this -> endereco = "";
            $this -> status   = true;
        }//fim do método construtor

        public function __construct(int $codigo, 
                                    string $nome, 
                                    float $cpf, 
                                    string $telefone, 
                                    string $endereco, 
                                    boolean $status)
        {
            $this -> codigo   = $codigo;
            $this -> nome     = $nome;
            $this -> cpf      = $cpf;
            $this -> telefone = $telefone;
            $this -> endereco = $endereco;
            $this -> status   = $status;
        }//fim do construtor de parâmetros

        //Metodo Get e Set
        public function __get(string $dado): mixed
        {
            return $this -> dado;
        }//fim get

        public function __set(string $variavel, string $novoDado): void
        {
            $this -> variavel = $novoDado;
        }//fim set

        public function imprimir(): string
        {
            return "<br>Código: ".$this -> codigo.
                    "<br>Nome: ".$this -> nome.
                    "<br>CPF: ".$this -> cpf.
                    "<br>Telefone: ".$this -> telefone.
                    "<br>Endereço: ".$this -> endereco.
                    "<br>Status: ".$this -> status;
        }//fim metodo


    } // Fim da classe Pessoa

?>