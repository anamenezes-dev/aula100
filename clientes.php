<?php
// cria conexão com o mysql Workbench
$dbHost='localhost';
$dbUsername='root';
$dbPassword='alunolab';
$dbName='banco';
$conexao=new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);

// verificar se a conexão foi estabelecida
if ($conexao->connect_errno) {
    die("Erro na conexão: " . $conexao->connect_error);
}
// 
if (isset($_POST['submit'])) {

    $idclientes = $_POST['idclientes'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO clientes
            (idclientes, nome, email, telefone)
            VALUES
            ($idclientes, '$nome', '$email', '$telefone')";

    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Cliente cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . mysqli_error($conexao);
    }
}
?>







?>