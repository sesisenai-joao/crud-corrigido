<?php
// Edição com erro de lógica (não busca o ID corretamente)
include("conexao.php");

$id = $_GET["id"];

if(is_numeric($id)) die("NON-NUMERIC!!");

$sql = "SELECT * FROM usuarios WHERE id = $id";
$res = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];

    $regex = '/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/'; 
    if(!preg_match($regex, $email)) {
        die("Email inválido! <a href='index.php'>Voltar</a>");
    }

    $sql = "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>

<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $user['nome'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>"><br>
    <input type="submit" value="Salvar">
</form>