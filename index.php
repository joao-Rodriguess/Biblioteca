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
</head>

<body>
    <?php include 'header.php'; ?>

    <div id="content">
        <!--carousel improvisado-->
        <div id="carrosel_livros">
            <div id="carousel_livros" class="carousel slide" data-bs-ride="carousel" style=" margin-top: 20px; ">
                <div class="carousel-inner">
                    <?php
                    $sql = "SELECT * FROM obras";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $first = true;
                        while ($row = $result->fetch_assoc()) {
                            if ($first) {
                                echo "<div class='carousel-item active'>";
                                $first = false;
                            } else {
                                echo "<div class='carousel-item'>";
                            }
                            echo "<img src='" . $row['foto'] . "' class='d-block w-100' alt='...'>";
                            echo "</div>";
                        }
                    } else {
                        echo "<div class='carousel-item active'>";
                        echo "<img src='https://via.placeholder.com/1200x400' class='d-block w-100' alt='...'>";
                        echo "</div>";
                    }
                    ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel_livros"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel_livros"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

    </div>

    <div id="footer">

    </div>


</body>

</html>