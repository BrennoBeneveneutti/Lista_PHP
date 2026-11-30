<?php
// Configurações de conexão com o banco de dados
$host = 'localhost';
$dbname = 'nome_do_seu_banco'; // Substitua pelo nome do seu banco
$username = 'root';             // Substitua pelo seu usuário
$password = '';                 // Substitua pela sua senha

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (!empty($nome) && !empty($email) && !empty($telefone)) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Inserção na tabela usuarios
            $sql = "INSERT INTO usuarios (nome, email, telefone) VALUES (:nome, :email, :telefone)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone
            ]);

            $mensagem = "<p style='color: green;'>Dados inseridos com sucesso na tabela!</p>";
        } catch (PDOException $e) {
            $mensagem = "<p style='color: red;'>Erro ao inserir: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        $mensagem = "<p style='color: orange;'>Preencha todos os campos!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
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
    <h2>Cadastro</h2>

    <?php echo $mensagem; ?>

    <form method="POST" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" required><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>