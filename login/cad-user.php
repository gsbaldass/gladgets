<?php
    require_once 'conexao.php'; // incluindo o arquivo conexao.php

    if (isset($_POST['cadastrar'])){ //
        $nome = $_POST['nome'];
        $login = $_POST['email'];
        $senha1 = $_POST['password'];
        $senha = md5($senha1); // senha criptografada

        // montar o sql para inserir informações //
        $sql = "insert into USUARIO (nomeUsuario, loginUsuario, senha, dataAlteracao) values ";
        $sql .= "('$nome', '$login', '$senha', now())"; 
        $resultado = mysqli_query($con, $sql);


        if ($resultado) {
            echo 'Registro Cadastrado com Sucesso';
        }
        else {
            echo 'Erro ao cadastrar o registro: '.mysqli_error($con);
        }
    }
?>