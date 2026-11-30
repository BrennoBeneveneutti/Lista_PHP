<?php
session_start();

// Verifica se a sessão está aberta/ativa
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Lógica para quebrar/destruir a sessão (Logout)
if (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding-top: 60px;
        }
        main {
            display: inline-block;
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 8px 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main>
        <h2>Painel Principal</h2>
        <p>Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>.</p>

        <a href="painel.php?acao=logout">
            <button type="button">Sair</button>
        </a>
    </main>
</body>
</html>