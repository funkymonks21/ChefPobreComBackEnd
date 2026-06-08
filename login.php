<?php
require_once 'conexao.php';

// Se o usuário já estiver logado, manda ele pra Home
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // Busca o usuário no banco
    $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    // password_verify descobre se a senha digitada bate com o Hash do banco
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Cria a "Credencial" do usuário (Logado!)
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        // Manda pro inicio
        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}

include 'header.php';
?>

<main class="container-centralizado">            
    <section class="form-container">
        <h1>Login</h1>
        <p>Bem-vindo de volta, Chef!</p>

        <?php if ($erro): ?>
            <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $erro ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="formulario-padrao">
            <div class="campo">
                <label for="email">Seu E-mail:</label>
                <input type="email" id="email" name="email" placeholder="ex: joao@email.com" required>
            </div>
            <div class="campo">
                <label for="senha">Sua Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="********" required>
            </div>
            <div class="acoes-form">
                <button type="submit" class="btn btn-receita btn-full">Entrar</button>
            </div>
        </form>
        
        <div class="rodape-form">
            <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se aqui</a> e mande sua receita!</p>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>