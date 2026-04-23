<?php
    $servidor= "localhost";
    $usuario="root";
    $senha = "";
    $base = "gladgets";

    $con = mysqli_connect($servidor, $usuario, $senha, $base);

    if (!$con){
        echo "Erro";
    } else {
        echo "conectou";
    }
?>