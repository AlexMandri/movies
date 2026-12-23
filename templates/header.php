<?php
require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../globals.php";
require_once __DIR__ . "/../models/Message.php";

$message = new Message($BASE_URL);
$flassMessage = $message->getMessage();
if (!empty($flassMessage["msg"])) {
    // Limpar a mensagem
    $message->clearMessage();
}
?>

<!DOCTYPE html>
<html lang="pt_br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmes</title>
    <link rel="icon" href="<?= $BASE_URL ?>img/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $BASE_URL ?>CSS/styles.css">
    <link rel="stylesheet" href="<?= $BASE_URL ?>CSS/style-auth.css">
</head>

<body>
    <header>
        <nav id="main-navbar" class="navbar navbar-expand-lg">
            <a href="<?= $BASE_URL ?>" class="navbar-brand">
                <img src="<?= $BASE_URL ?>img/logo.png" alt="Filmes" id="logo">
                <span id="filmes-title">Filmes</span>
            </a>
            <button class="navbar-toggler" type="button"><i class="fas fa-bars"></i></button>
            <form method="GET" id="search-form">
                <input type="text" class="form-control" placeholder="Buscar Filmes">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="collapse navbar-collapse " id="navbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="<?= $BASE_URL ?>auth.php" class="nav-link">
                            Entrar / Cadastrar
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <?php if (!empty($flassMessage["msg"])): ?>
        <div class="msg-container">
            <p class="msg <?= $flassMessage["type"] ?>"><?= $flassMessage["msg"] ?></p>
        </div>
    <?php endif; ?>

    <div id="main-container">