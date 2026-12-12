<?php
include('config.php');

$img = "../html/imagens/fundoA.png";
echo "<body style='background-image: url($img); background-position: center; background-size: 8%;'>";

$cadastro = true;
if(isset($_REQUEST['id'])){
  $cadastro = false;
}

$nome="";
$email="";
$login="";
$senha="";
$id="";
$op=1;
$acao="create.php";

if ( $cadastro == false) {
  $dados = lerDados($_REQUEST['id'], $nomeArq);
  $nome = $dados['nome'];
  $email = $dados['email'];
  $login = $dados['login'];
  $senha = $dados['senha'];
  $id = $dados['id'];
  $op = 2;
  $acao = "update.php";
}

$pagina = preencherPagina($nome, $email, $login, $senha, $id, $op, $form, $acao);

echo $pagina;

function preencherPagina($nome, $email, $login, $senha, $id, $op, $form, $acao){
  $pagina = file_get_contents("../" . $form);
  $pagina = str_replace("#nome", $nome, $pagina);
  $pagina = str_replace("#email", $email, $pagina);
  $pagina = str_replace("#login", $login, $pagina);
  $pagina = str_replace("#senha", $senha, $pagina);
  $pagina = str_replace("#id", $id, $pagina);
  $pagina = str_replace("#op", $op, $pagina);
  $pagina = str_replace("#acao", $acao, $pagina);
  return $pagina;
}

function lerDados($id, $nomeArq) {
  $nomeArq = "../" . $nomeArq;
  $dadosJson = file_get_contents($nomeArq);
  $dados = [];

  $dadosUsuarios = json_decode($dadosJson, true);
  foreach($dadosUsuarios as $usuario) {
    if ($usuario["id"] == $id) {
      $dados = $usuario;
      break;
    }
  }
  return $dados;
}

echo "</body>";

?>