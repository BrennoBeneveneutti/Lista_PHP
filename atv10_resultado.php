<?php
session_start();

$resultado = $_SESSION["resultado_imc"] ?? null;
unset($_SESSION["resultado_imc"]);

if ($resultado === null) {
    header("Location: atv10.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do IMC</title>
</head>
<body>
    <h1>Resultado</h1>
    <p>IMC: <?= number_format($resultado["imc"], 2, ",", ".") ?></p>
    <p>Classificação: <?= htmlspecialchars($resultado["classificacao"], ENT_QUOTES, "UTF-8") ?></p>
    <a href="atv10.php">Calcular novamente</a>
</body>
</html>
