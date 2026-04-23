<?php
    require_once 'topo.php';
?>
<?php
    if(isset($_GET['p'])){
        $p = $_GET['p'];

        switch($p){
            case 1: require_once 'pages/celulares.php';
            break;
            case 2: require_once 'login/login.php';
            break;
            case 3: require_once 'login/cadastro.php';
            break;
            case 4: require_once 'user/home.php';
            break;
            case 5: require_once 'login/cad-user.php';
            break;
            case 6: require_once 'meio.php';
            break;
            case 7: require_once 'meio.php';
            break;
            case 8: require_once 'pages/gadgets.php';
            break;
            case 9: require_once 'pages/novidades.php';
            break;
            case 10: require_once 'pages/notebooks.php';
            break;
            }
    } else {
        require_once 'meio.php';
    }
?>
<?php
    require_once 'rodape.php';
?>