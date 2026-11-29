<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Números do intervalo</title>
    <style>
        .numero-intervalo {
            display: inline-block;
            margin: 4px;
            padding: 6px 10px;
            background-color: #e8f0fe;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Exibir intervalo</h1>
    <form method="post">
        <label for="inicio">Primeiro número inteiro:</label>
        <input type="number" id="inicio" name="inicio" step="1" required>
        <br>
        <label for="fim">Segundo número inteiro:</label>
        <input type="number" id="fim" name="fim" step="1" required>
        <br>
        <button type="submit">Exibir</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $inicio = filter_input(INPUT_POST, "inicio", FILTER_VALIDATE_INT);
        $fim = filter_input(INPUT_POST, "fim", FILTER_VALIDATE_INT);

        if ($inicio === false || $inicio === null || $fim === false || $fim === null) {
            echo "<p>Informe dois números inteiros válidos.</p>";
        } else {
            $menor = min($inicio, $fim);
            $maior = max($inicio, $fim);

            if ($maior - $menor > 999) {
                echo "<p>O intervalo pode conter no máximo 1.000 números.</p>";
            } else {
                echo "<div aria-label=\"Números do intervalo\">";
                $quantidade = $maior - $menor;
                for ($deslocamento = 0; $deslocamento <= $quantidade; $deslocamento++) {
                    $numero = $menor + $deslocamento;
                    echo '<span class="numero-intervalo">' . $numero . "</span>";
                }
                echo "</div>";
            }
        }
    }
    ?>
</body>
</html>
