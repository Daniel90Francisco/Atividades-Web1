<?php

$operacao = $_POST['operacao'];

switch($operacao){

    case "soma":
        include("calcula_soma.php");
        break;

    case "sub":
        include("calcula_sub.php");
        break;

    case "mult":
        include("calcula_mult.php");
        break;

    case "div":
        include("calcula_div.php");
        break;

    default:
        echo "Página inválida";
}

?>