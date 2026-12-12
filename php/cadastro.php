<?php
include("config.php");
$nomeArq = "../" . $nomeArq;
$img = "../html/imagens/fundoA.png";
echo "<body style='background-color: #1e00ff; display:flex; flex-direction: column; font-family: Arial, sans-serif; align-items: center; background-image: url($img); background-position: center; background-size: 8%;'>";
echo "<h1 style='color: #fff; margin-top: 50px; margin-bottom: 50px; font-size: 45px;'>Usuários Cadastrados</h1>";


$existe = file_exists($nomeArq);

$jsonLido = file_get_contents($nomeArq);

$dadosLidos = json_decode($jsonLido, true);

if(empty($dadosLidos)) {
  echo "<div style='background-color:#fff; width: 600px; height: 110px; text-align: center; border-radius: 10px'>";
  echo "<h1 style='font-size:30px'>Nenhum usuário encontrado em nosso banco de dados...</h1></p>";
  echo "</div>";
} else {
  echo "<center><table style='background-color: #fff; width: 800px; border-radius: 10px;'><tr style='text-align: center;'><td style='border: 2px solid #ddd; border-radius: 10px 0 0 0; font-weight: bold; background: #ddd; padding: 10px;'>Login</td><td style='border: 2px solid #ddd; font-weight: bold; background: #ddd; padding: 10px;'>Email</td><td style='border: 2px solid #ddd; border-radius: 0px 10px 0 0; font-weight: bold; background: #ddd; padding: 10px;'>Ações</td></tr>";
  foreach ($dadosLidos as $usuario) {
    $update = "crud.php?id=" . $usuario["id"];
    $delete = "delete.php?id=" . $usuario["id"];
    echo "<tr style='text-align: center;'>";
    echo "<td style='border: 2px solid #ddd; border-right: 0; border-radius: 10px 0 0 10px;'>";
    echo $usuario["login"];
    echo "</td><td style='border: 2px solid #ddd; border-right: 0; border-left: 0;'>";
    echo $usuario["email"];
    echo "</td><td style='height: 60px; border: 2px solid #ddd; border-left: 0; border-radius: 0 10px 10px 0;'>";
    echo "<a style='display: flex-inline; padding: 7px; margin: 2px; background: #000; border: none; border-radius: 4px; color: #fff; cursor: pointer; font-weight: bold; text-decoration: none;' href='" . $update . 
         "'>Alterar</a> &nbsp;" . 
         "<a style='display: flex-inline; padding: 7px; margin: 2px; background: #000; border: none; border-radius: 4px; color: #fff; cursor: pointer; font-weight: bold; text-decoration: none;' href='" . $delete . 
         "'>Excluir</a>";
    echo "</td></tr>";
  }
  echo "</table></center>";
}

echo "
  <form action='crud.php' method='post'>
  <button style='width: 130px; padding: 10px; background: #000; border: none; border-radius: 4px; color: #fff; font-size: 16px; cursor: pointer; font-weight: bold; margin-top: 50px; margin-bottom:30px;'>Novo Usuário</button>
  </form>
";


echo "</body>";
?>