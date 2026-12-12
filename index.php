<?php

$pagina = file_get_contents("html/menu.html");
$pagina = str_replace("#mensagem", " ", $pagina);

echo $pagina;
?>