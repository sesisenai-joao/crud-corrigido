<?php
// Listagem com erro de lógica (ordem incorreta e falta de conexão)
include("conexao.php");

$sql = "SELECT * FROM usuarios"; // Erro de SQL: FORM ao invés de FROM
$res = mysqli_query($conn, $sql);

echo "<h1>Lista de Usuários</h1>";

while ($user = mysqli_fetch_array($res)) {
    echo "Nome: " . $user['nome'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "<a href='editar.php?id=".$user["id"]."'>Editar</a>";
    echo " <a href='excluir.php?id=".$user["id"]."'>Excluir</a>";

    echo "<br><br>";
}
?>
<a href='cadastrar.php'>Cadastrar novo</a>