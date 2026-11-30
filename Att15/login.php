<?php
session_start();

// Se o usuário já estiver logado, redireciona direto para o painel
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header("Location: painel.php");
    exit;
}

$erro = "";

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_informado = $_POST['usuario'] ?? '';
    $senha_informada = $_POST['senha'] ?? '';

    // Credenciais pré-definidas no código
    $usuario_valido = "admin";
    $senha_valida = "1234";

    if ($usuario_informado === $usuario_valido && $senha_informada === $senha_valida) {
        // Credenciais corretas: inicia a sessão
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario_informado;
        
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 60px;
        }
        form {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input, button {
            width: 220px;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Usuário:</label><br>
        <input type="text" name="usuario" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>