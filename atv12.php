<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação de triângulo</title>
</head>
<body>
    <h1>Classificar triângulo</h1>
    <form method="post">
        <label for="lado1">Lado 1:</label>
        <input type="number" id="lado1" name="lado1" min="0" step="any" required>
        <br>
        <label for="lado2">Lado 2:</label>
        <input type="number" id="lado2" name="lado2" min="0" step="any" required>
        <br>
        <label for="lado3">Lado 3:</label>
        <input type="number" id="lado3" name="lado3" min="0" step="any" required>
        <br>
        <button type="submit">Classificar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $lados = [];
        foreach (["lado1", "lado2", "lado3"] as $campo) {
            $valor = $_POST[$campo] ?? "";
            if (!is_numeric($valor) || !is_finite((float) $valor) || (float) $valor <= 0) {
                $lados = [];
                break;
            }
            $lados[] = (float) $valor;
        }

        if (count($lados) !== 3) {
            echo "<p>Informe três lados numéricos maiores que zero.</p>";
        } else {
            sort($lados);
            [$menor, $meio, $maior] = $lados;

            if ($menor + $meio <= $maior) {
                echo "<p>Os lados informados não formam um triângulo.</p>";
            } elseif ($menor === $maior) {
                echo "<p>Triângulo equilátero.</p>";
            } elseif ($menor === $meio || $meio === $maior) {
                echo "<p>Triângulo isósceles.</p>";
            } else {
                echo "<p>Triângulo escaleno.</p>";
            }
        }
    }
    ?>
</body>
</html>
