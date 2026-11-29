<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>
    <form action="atv10_calcular.php" method="post">
        <label for="peso">Peso em quilogramas:</label>
        <input type="number" id="peso" name="peso" min="0.1" step="any" required>
        <br>
        <label for="altura">Altura em metros:</label>
        <input type="number" id="altura" name="altura" min="0.1" step="any" required>
        <br>
        <button type="submit">Calcular IMC</button>
    </form>
</body>
</html>
