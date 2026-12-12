<?php
include("config.php");
$nomeArq = "../" . $nomeArq;

$pagina = file_get_contents("../html/menu.html");

echo "<body style='background-image: url(../html/imagens/fundoA.png); background-position: center; background-size: 8%;'>";

$login = $_REQUEST["login"];
$senha = $_REQUEST["senha"];

$erro = true; 

$dadosJson = file_get_contents($nomeArq);
$dadosUsuarios = json_decode($dadosJson, true);

foreach ($dadosUsuarios as $usuario) {
    if ($usuario['login'] == $login && $usuario['senha'] == $senha) {
        $erro = false;
        break;
    }
}

if ($erro) {
    $msg = "<h3 style='margin-top: 10px;'>Login ou senha incorretos. Tente novamente!</h3>";
    $pagina = str_replace("#mensagem", $msg, $pagina);
    $pagina = str_replace("php/menu.php", "menu.php", $pagina);
    echo $pagina;
    exit();
}

echo "</body>";

header("Location: ../html/home.html");
?>