<?php
    session_start();

    require_once 'conexao.php';
    if(isset($_POST['logar'])){
        $usuario = $_POST['email'];
        $senha = $_POST['password'];
        $senha1 = md5($senha);
        $sql = "select * from USUARIO where loginUsuario = '$usuario' and senha = '$senha1'";

        $resultado = mysqli_query($con,$sql);
        $linha = mysqli_fetch_assoc($resultado);
        echo "<pre>";
        var_dump($linha);
        echo "</pre>";
        if (mysqli_num_rows($resultado) == 1){
            echo "Acesso liberado";
            header('Location: ../index.php?p=4');
            $_SESSION['nomeUsuario'] = $linha["nomeUsuario"];
            $_SESSION['loginUsuario'] = $linha["loginUsuario"];
        }
        else{
            echo "Erro ao logar";
            header('Location: ../index.php');
        }
    }
?>