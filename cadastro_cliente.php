<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuário - Bureger lab</title>
    <link rel="stylesheet" href="style_cliente.css">
</head>

<body>
    <div class="container">
        <h1>Cadastro de usuário</h1>
        <p class="substituto">Crie sua conta para acessar o sistema</p>

        <?php
        if (isset($_GET['erro']) && $_GET['erro'] === 'email') {
            echo '<div class="mensagem-erro">Este email já está cadastrado.</div>';
        }
        ?>

        <form action="salvar_cliente.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Digite seu email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite seu senha" required>
            </div>

            <button type="submit" class="botao-link">Cadastrar</button>
        </form>
        <div class="nav-links">
            <p>Já tem conta? <a href="login_cliente.php"> Fazer login</a></p>
        </div>
    </div>

</body>

</html>