<?php
require_once("db.php");
require_once("globals.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="./CSS/styles.css">
</head>

<body>
    <header>
        <nav id="main-navbar" class="navbar navbar-expand-lg">
            <a href="<?= $BASE_URL ?>" class="navbar-brand"><span id="filmes-title"></span></a>
            <button class="navbar-toggler" type="button"><i class="fas fa-bars"></i></button>
            <form method="GET" id="serch-form">
                <input type="text" class="form-control" placeholder="Buscar Filmes">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="collapse navbar-collapse "id="navbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="<?$BASE_URL ?>auth.php" class="nav-link">
                            Entrar / Cadastrar
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <footer id="footer">
        <ul>
            <li>
                <a href="#">
                    <i class="fab fa-facebook-square"></i>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fab fa-instagram"></i>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fab fa-youtube"></i>
                </a>
            </li>
        </ul>
        <div id="footer-link-container">
            <ul>
                <li>
                    <a href="#">Adicionar filme</a>
                </li>
                <li>
                    <a href="#">Adicionar crítica</a>
                </li>
                <li>
                    <a href="#">Entrar / Registrar</a>
                </li>
            </ul>
        </div>
        <p>&copy; 2026 Alexandre Henrique Mandri</p>
    </footer>
</body>

</html>