<?php
require_once __DIR__ . "/globals.php";
require_once __Dir__ . "/templates/header.php";
?>

<!-- Formulário de login e cadastro -->

<div id="main-container" class="container-fluid">
    <div class="auth-wrapper">
        <div class="auth-card" id="authCard">

            <!--Inicio Login -->

            <div class="auth-panel login-panel" id="login-container">

                <h2>Entrar</h2>
                <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                    <input type="hidden" name="type" value="login">

                    <div class="form-group">
                        <label for="email">E-mail:</label>
                        <input type="email" class="form-control" id="login-email" name="email" placeholder="Digite seu e-mail">
                    </div>

                    <div class="form-group">
                        <label for="password">Senha:</label>
                        <input type="password" class="form-control" id="login-password" name="password" placeholder="Digite sua senha">
                    </div>

                    <input type="submit" class="btn card-btn" value="Entrar">
                </form>

                <div class="auth-switch">
                    <p>Ainda não tem uma conta?</p>
                    <button type="button" onclick="flipCard()">Criar conta</button>
                </div>

            </div>

            <!-- fim login -->
            <!--Inicio Cadastro -->

            <div class="auth-panel register-panel" id="register-container">

                <h2>Criar Conta</h2>
                <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                    <input type="hidden" name="type" value="register">
                    <div class="form-group">
                        <label for="email">E-mail:</label>
                        <input type="email" class="form-control" id="register-email" name="email" placeholder="Digite seu e-mail">
                    </div>

                    <div class="form-group">
                        <label for="name">Nome:</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Digite seu nome">
                    </div>

                    <div class="form-group">
                        <label for="lastname">Sobrenome:</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Digite seu sobrenome">
                    </div>

                    <div class="form-group">
                        <label for="password">Senha:</label>
                        <input type="password" class="form-control" id="register-password" name="password" placeholder="Digite sua senha">
                    </div>

                    <div class="form-group">
                        <label for="confirmpassword">Confirmação de senha:</label>
                        <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirme sua senha">
                    </div>

                    <input type="submit" class="btn card-btn" value="Registrar">
                </form>

                <div class="auth-switch">
                    <p>Já possui uma conta?</p>
                    <button type="button" onclick="flipCard()">Entrar</button>
                </div>

            </div>

            <!-- Fim cadasto -->

        </div> <!-- auth-card -->
    </div> <!-- auth-wrapper -->
</div> <!-- main-container -->

<script src="<?= $BASE_URL ?>JS/auth.js"></script>

<?php
require_once("./templates/footer.php");
?>