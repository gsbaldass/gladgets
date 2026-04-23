
<?php
    require_once '../login/conexao.php'; // incluindo o arquivo conexao.php
    require_once '../user/compra.php';

    if (isset($_POST['confirmar'])){ //
        $confi = $_POST['login'];
        $compra = $_POST['celular'];
            
        $sql = "insert into COMPRA (nomeCompra, loginUsuario, dataAlteracao) values ";
        $sql .= "('$compra', '$confi', now())"; 
        $resultado = mysqli_query($con, $sql);
    
        if ($resultado) {
            echo 'Registro Cadastrado com Sucesso';
        }
        else {
            echo 'Erro ao cadastrar o registro: '.mysqli_error($con);
        }
        // $sqlcompra = "insert into COMPRA (nomeCompra, dataAlteracao, loginUsuario) values";
        // $sqlcompra .= "('$produto', now(),'$confi')";
        // $rcompra = mysqli_query($con, $sqlcompra);
    }
?>