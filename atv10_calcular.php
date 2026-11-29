<?php
session_start();

$peso = filter_input(INPUT_POST, "peso", FILTER_VALIDATE_FLOAT);
$altura = filter_input(INPUT_POST, "altura", FILTER_VALIDATE_FLOAT);

if ($peso === false || $peso === null || $altura === false || $altura === null || $peso <= 0 || $altura <= 0) {
    http_response_code(400);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head><meta charset="UTF-8"><title>Dados inválidos</title></head>
    <body>
        <p>Informe um peso e uma altura válidos, maiores que zero.</p>
        <a href="atv10.php">Voltar</a>
    </body>
    </html>
    <?php
    exit;
}

$imc = $peso / ($altura * $altura);

if ($imc < 18.5) {
    $classificacao = "Abaixo do peso";
} elseif ($imc < 25) {
    $classificacao = "Peso normal";
} elseif ($imc < 30) {
    $classificacao = "Sobrepeso";
} else {
    $classificacao = "Obesidade";
}

$_SESSION["resultado_imc"] = [
    "imc" => $imc,
    "classificacao" => $classificacao,
];

header("Location: atv10_resultado.php");
exit;
