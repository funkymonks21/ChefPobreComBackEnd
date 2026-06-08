<?php
require_once 'conexao.php';

$erro = '';
$sucesso = '';

// Validação de Back-end (Quando o formulário é enviado)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $senha_confirma = $_POST['senha_confirma'];

    // 1. Verifica se tem campo vazio (segurança extra no backend)
    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = "Por favor, preencha todos os campos.";
    } 
    // 2. Verifica se as senhas batem
    elseif ($senha !== $senha_confirma) {
        $erro = "As senhas não coincidem!";
    } 
    else {
        // 3. Verifica se o e-mail já existe no banco
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $erro = "Este e-mail já está cadastrado!";
        } else {
            // 4. Salva o usuário com HASH de senha (Super seguro)
            $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            if ($stmt->execute([$nome, $email, $senha_criptografada])) {
                $sucesso = "Cadastro realizado com sucesso! Você já pode fazer login.";
            } else {
                $erro = "Erro interno ao cadastrar. Tente novamente.";
            }
        }
    }
}

include 'header.php'; // Traz o visual do topo
?>

<main class="container-centralizado">            
    <section class="form-container">
        <h1>Criar Conta</h1>
        <p>Junte-se à comunidade Chef Pobre!</p>

        <?php if ($erro): ?>
            <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $erro ?>
            </div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div style="background-color: #ccffcc; color: #006600; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $sucesso ?>
            </div>
        <?php endif; ?>

        <!-- Formulário com validação Front-end (required) e onsubmit do JS -->
        <form action="cadastro.php" method="POST" class="formulario-padrao" id="formCadastro" onsubmit="return validarFormulario()">
            <div class="campo">
                <label for="nome">Seu Nome:</label>
                <input type="text" id="nome" name="nome" placeholder="ex: João da Silva" required>
            </div>
            <div class="campo">
                <label for="email">Seu E-mail:</label>
                <input type="email" id="email" name="email" placeholder="ex: joao@email.com" required>
            </div>
            <div class="campo">
                <label for="senha">Sua Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="********" required minlength="6">
            </div>
            <div class="campo">
                <label for="senha_confirma">Confirme a Senha:</label>
                <input type="password" id="senha_confirma" name="senha_confirma" placeholder="********" required minlength="6">
            </div>
            <div class="acoes-form">
                <button type="submit" class="btn btn-receita btn-full">Cadastrar</button>
            </div>
        </form>

        <div class="rodape-form">
            <p>Já tem uma conta? <a href="login.php">Faça login aqui</a>.</p>
        </div>
    </section>
</main>

<script>
function validarFormulario() {
    const senha = document.getElementById('senha').value;
    const confirma = document.getElementById('senha_confirma').value;

    if (senha !== confirma) {
        alert("Atenção: As senhas não são iguais!");
        return false;
    }
    return true; 
}
</script>

<?php include 'footer.php'; ?>