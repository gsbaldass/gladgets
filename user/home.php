<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BUNITIN</title>
</head>
<body>
    <h1>
        Este é o meu Dashboard
    </h1>
    Seja Bem vindo <strong><?=$_SESSION['nomeUsuario'];?></strong>

    <?php
        require_once 'login/conexao.php';
        $login = $_SESSION['loginUsuario'];

        $sql = "select * from COMPRA where loginUsuario = '$login'";
        $result = mysqli_query($con, $sql);
        
        while($row = mysqli_fetch_assoc($result)){
            echo "<p>Nome do celular: ".$row['nomeCompra']."</p>";
            echo "<p>Data da compra: ".$row['dataAlteracao']."</p>";
        }
    
    ?>
</body>
</html>