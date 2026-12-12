<?php
  include("config.php");
  $nomeArq = "../" . $nomeArq;

  $dados = [];
  if (file_exists($nomeArq)) {
    $dadosJson = file_get_contents($nomeArq);
    $dados = json_decode($dadosJson, true);
  }

  $id = gerarId($dados);

  $dadosForm = [];
  $dadosForm['id'] = $id;
  $dadosForm['nome'] = $_REQUEST['nome'];
  $dadosForm['email'] = $_REQUEST['email'];
  $dadosForm['login'] = $_REQUEST['login'];
  $dadosForm['senha'] = $_REQUEST['senha'];

  array_push($dados, $dadosForm);

  $dadosJson = json_encode($dados);

  file_put_contents($nomeArq, $dadosJson);

  header("Location: cadastro.php");

  function gerarId($dados) {
    $ids = array_column($dados, 'id');
    $id = 0;
    if (count($ids) > 0) {
      $id = max($ids);
    }
    $id++;
    return $id;
  }

?>