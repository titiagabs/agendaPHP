<?php 
    namespace Projeto\model; //Determinando local do arquivo Pessoa
    require_once('Endereco.php');
    use Projeto\model\Endereco;

    class Pessoa{
        //public - todo mundo visualiza
        //protected - Familia visualiza (herança)
        //private - apenas a classe mãe visualiza

        private int      $codigo; // Tipo de variável
        private string   $nome;
        private float    $cpf;
        private string   $telefone;
        private Endereco $endereco;
        private bool     $status; // true or false

        public function __construct(int      $codigo, 
                                    string   $nome, 
                                    float    $cpf, 
                                    string   $telefone, 
                                    Endereco $endereco, 
                                    bool     $status)
        {
            $this -> codigo   = $codigo; //metodo set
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
                    "<br>Endereço: ".$this -> endereco -> imprimir().
                    "<br>Status: ".$this -> status;
        }//fim metodo


    } // Fim da classe Pessoa

?>