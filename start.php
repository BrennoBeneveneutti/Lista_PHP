<?php
session_start();

$usuarioCorreto = "admin";
$senhaCorreta = "1234";

if (isset($_POST["usuario"], $_POST["senha"])) {
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
        session_regenerate_id(true);
        $_SESSION["usuario"] = $usuario;
        header("Location: home.php");
        exit;
    }
}

header("Location: login.php?erro=1");
exit;
?>