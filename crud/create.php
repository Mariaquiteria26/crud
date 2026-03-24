<?php
include "conexao.php";

$nome = $_POST['nome'];
$dt_nasc = $_POST['dt_nasc'];
$cpf = $_POST['cpf'];

$sql = "INSERT INTO infor2 (nome, dt_nasc, cpf) VALUES (:nome, :dt_nasc, :cpf)";

$query = $conn->prepare($sql);

$query->bindValue(':nome', $nome);
$query->bindValue(':dt_nasc', $dt_nasc);
$query->bindValue(':cpf', $cpf);

$query->execute();

echo "Salvo!!!!!!!!";
?>