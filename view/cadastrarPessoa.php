<?php 
    namespace Projeto\view;
    require_once("../model/Pessoa.php");// chamando o arquivo
    require_once("../model/Endereco.php");
    use Projeto\model\Pessoa;// chamando a classe que esta no arquivo Pessoa.php
    use Projeto\model\Endereco;
    // instanciar uma variavel  da classe pessoa
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Pessoa</title>
</head>
<body>
    <h1>Cadastrar cliente</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/><br>
        <label>Nome: </label>
        <input type="text" name="nome" id="nome"/><br>
        <label>CPF: </label>
        <input type="number" name="cpf" id="cpf"/><br>
        <label>Telefone: </label>
        <input type="text" name="telefone" id="telefone"/><br>
        <label>Status: </label>
        <input type="text" name="status" id="status"/><br>
        <label>Logradouro: </label>
        <input type="text" name="logradouro" id="logradouro"><br>
        <label>Número: </label>
        <input type="number" name="numero" id="numero"><br>
        <label>Bairro: </label>
        <input type="text" name="bairro" id="bairro"><br>
        <label>CEP: </label>
        <input type="text" name="cep" id="cep"><br>
        <label>Complemento: </label>
        <input type="text" name="complemento" id="complemento"><br>
        <label>Cidade: </label>
        <input type="text" name="cidade" id="cidade"><br>
        <label>Estado: </label>
        <input type="text" name="estado" id="estado"><br>
        <label>País: </label>
        <input type="text" name="pais" id="pais"><br>
        <button type="submit">Cadastrar
            <?php
                try{
                    $codigo      = $_POST['codigo'];
                    $nome        = $_POST['nome'];
                    $cpf         = $_POST['cpf'];
                    $telefone    = $_POST['telefone'];
                    $status      = $_POST['status'];
                    $logradouro  = $_POST['logradouro'];
                    $numero      = $_POST['numero'];
                    $bairro      = $_POST['bairro'];
                    $cep         = $_POST['cep'];
                    $complemento = $_POST['complemento'];
                    $cidade      = $_POST['cidade'];
                    $estado      = $_POST['estado'];
                    $pais        = $_POST['pais'];
                    //instanciar a variavel pessoa com dados
                    $endereco = new Endereco($codigo, $logradouro, $numero, $bairro, $cep, $complemento, $cidade, $estado, $pais);
                    $pessoa = new Pessoa($codigo, $nome, $cpf, $telefone, $endereco, $status);
                }catch(Except $erro){
                    echo "Algo deu errado! <br><br> $erro";
                }
            ?>
        </button>
        <?php 
            echo $pessoa -> Imprimir();
        ?>
    </form>
    <button><a href="index.php">Voltar</a></button>
</body>
</html>