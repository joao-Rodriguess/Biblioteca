<!DOCTYPE html>
<html lang="en">
<?php include 'conexao.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Autores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style/estilos_novos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <div>
        <h2>Cadastro de Autores</h2>
        <form action="">
            <input type="text" placeholder="Nome">
            <input type="text" placeholder="Endereço">
            <input type="text" placeholder="Telefone">
            <button type="submit">Cadastrar</button>
        </form>
    </div>

</body>

</html>