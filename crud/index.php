<?php
include "conexao.php";

$sql = "SELECT * FROM infor2";
$query = $conn->prepare($sql);
$query->execute();

$dados = $query->fetchAll();
?>

<h2>Lista de Pessoas</h2>

<a href="formulario.php">Novo Cadastro</a>
<br><br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Data Nasc</th>
        <th>CPF</th>
    </tr>

    <?php foreach ($dados as $row) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td><?= $row['dt_nasc'] ?></td>
            <td><?= $row['cpf'] ?></td>
        </tr>
    <?php } ?>
</table