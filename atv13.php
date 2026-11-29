<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estatísticas de números</title>
</head>
<body>
    <h1>Estatísticas de números</h1>
    <form method="post">
        <label for="numeros">Digite números separados por vírgula ou espaço:</label>
        <br>
        <input type="text" id="numeros" name="numeros" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $valorRecebido = $_POST["numeros"] ?? "";
        $entrada = is_string($valorRecebido) ? trim($valorRecebido) : "";
        $itens = preg_split('/[\s,;]+/', $entrada);
        $numeros = [];
        $valido = $entrada !== "";

        foreach ($itens as $item) {
            if (!is_numeric($item) || !is_finite((float) $item)) {
                $valido = false;
                break;
            }
            $numeros[] = (float) $item;
        }

        if (!$valido || count($numeros) === 0) {
            echo "<p>Informe uma lista válida de números.</p>";
        } else {
            echo "<p>Soma: " . array_sum($numeros) . "</p>";
            echo "<p>Maior número: " . max($numeros) . "</p>";
            echo "<p>Menor número: " . min($numeros) . "</p>";
        }
    }
    ?>
</body>
</html>
