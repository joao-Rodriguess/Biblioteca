<!DOCTYPE html>
<html lang="en">

<?php include 'conexao.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style/estilos_novos.css">
    <style>
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 20px;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 50%;
            margin: auto;
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>
    <div>
        <h2>Cadastro de Obras</h2>
        <form action="">
            <label for="">Titulo</label>
            <input type="text">
            <label for="">Autor</label>
            <input type="text">
            <label for="">Editora</label>
            <input type="text">
            <label for="">Ano</label>
            <input type="text">
            <label for="">Genero</label>
            <input type="text">
            <label for="">Quantidade</label>
            <input type="text">
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>

</html>