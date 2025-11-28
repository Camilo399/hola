// CÓDIGO SOLO PARA REDIRIGIR CON ERROR, SIN ELIMINACIÓN EN CASCADA
<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id_entrenador = trim($_GET["id"]);
    
    $sql = "DELETE FROM entrenador WHERE id_entrenador = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_entrenador;
        
        if(mysqli_stmt_execute($stmt)){
            header("location: listar_entrenador.php");
            exit();
        } else{
            header("location: listar_entrenador.php?error=fk_asignacion");
            exit();
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else{
    header("location: listar_entrenador.php");
    exit();
}
?>