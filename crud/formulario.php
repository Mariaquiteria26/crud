<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form method="POST" action="create.php">
        Nome:
        <input type="text" name="nome" required><br><br>
        
        Data de nascimento:
        <input type="date" name="dt_nasc" required><br><br>
        
        CPF:
        <input type="text" name="cpf" required><br><br>
        
        <button type="submit">Cadastrar</button>
    </form>

</body>
</html>
