<?php
include("session_es.php");

if(isset($_SESSION['usuario'])){
    if ($_SESSION['usuario']['tipo_usuario'] == "admin"){
    	$buscar = $_POST['buscar'];
        header("Location: ../view/administrador/peliculas_session_es.php?buscar={$buscar}");

    }else if($_SESSION['usuario']['tipo_usuario'] == "user"){
        $buscar = $_POST['buscar'];
        header("Location: ../view/usuario/peliculas_session_es.php?buscar={$buscar}");

    }
}else{
	$buscar = $_POST['buscar'];
	header("Location: ../view/peliculas_es.php?buscar={$buscar}");
}
?>