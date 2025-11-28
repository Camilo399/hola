<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Estado de Jugador";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_estado_jugador = "";
$nombre_estado = "";
$nombre_estado_err = "";

if(isset($_POST["id_estado_jugador"]) && !empty($_POST["id_estado_jugador"])){
    
    $id_estado_jugador = $_POST["id_estado_jugador"];
    
    if(empty(trim($_POST["nombre_estado"]))){
        $nombre_estado_err = "Por favor, ingrese el nombre del estado.";
    } else{
        $nombre_estado = trim($_POST["nombre_estado"]);
        
        $sql_check = "SELECT id_estado_jugador FROM estado_jugador WHERE nombre_estado = ? AND id_estado_jugador <> ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "si", $param_nombre, $param_id_actual);
            $param_nombre = $nombre_estado;
            $param_id_actual = $id_estado_jugador;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_estado_err = "Este estado ya existe en otro registro.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_estado_err)){
        $sql = "UPDATE estado_jugador SET nombre_estado=? WHERE id_estado_jugador=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $param_nombre, $param_id);
            $param_nombre = $nombre_estado;
            $param_id = $id_estado_jugador;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_estado_jugador.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización.</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);

} else {
    
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_estado_jugador = trim($_GET["id"]);
        
        $sql = "SELECT nombre_estado FROM estado_jugador WHERE id_estado_jugador = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_estado_jugador;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $nombre_estado = $row["nombre_estado"];
                } else{
                    header("location: listar_estado_jugador.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_estado_jugador.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_estado_jugador" value="<?php echo htmlspecialchars($id_estado_jugador); ?>">
            <fieldset>
                <legend><i class="fas fa-clipboard-list"></i> Detalle del Estado</legend>
                <div class="form-group">
                    <label>Nombre del Estado</label>
                    <input type="text" name="nombre_estado" class="form-control" value="<?php echo htmlspecialchars($nombre_estado); ?>">
                    <span class="text-danger"><?php echo $nombre_estado_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_estado_jugador.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>