<?php
// Cadastro com erros de sintaxe e falta de validação
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];

    $regex = '/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/'; 
    if(!preg_match($regex, $email)) {
        die("Email inválido! <a href='index.php'>Voltar</a>");
    }

    $sql = "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        echo "Usuário cadastrado com sucesso!";
        echo "<a href='index.php'> Voltar</a><br>";
    } else {
        echo "Erro ao cadastrar!";
    }
}

?>

<form method="POST" action="cadastrar.php">
    <label for="nome">Nome: </label><input type="text" name="nome"><br>
    <label for="ameil">Email: </label><input type="email" name="email"><br>
    <input type="submit" value="Cadastrar">
</form>