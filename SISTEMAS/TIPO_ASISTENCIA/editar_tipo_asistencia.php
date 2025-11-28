<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Tipo de Asistencia";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_tipo_asistencia = "";
$nombre_tipo = "";
$nombre_err = "";


if(isset($_POST["id_tipo_asistencia"]) && !empty($_POST["id_tipo_asistencia"])){
    // PROCESAMIENTO POST (Guardar cambios)
    
    $id_tipo_asistencia = $_POST["id_tipo_asistencia"];
    
    // 1. Validar Nombre del Tipo
    $nombre_tipo = trim($_POST["nombre_tipo"]);
    if(empty($nombre_tipo)) { 
        $nombre_err = "Ingrese el nombre del tipo de asistencia."; 
    } else {
        // Verificar si el nombre ya existe en otro registro
        $sql_check = "SELECT id_tipo_asistencia FROM tipo_asistencia WHERE nombre_tipo = ? AND id_tipo_asistencia <> ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "si", $param_nombre, $param_id_actual);
            $param_nombre = $nombre_tipo;
            $param_id_actual = $id_tipo_asistencia;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_err = "Este nombre de tipo de asistencia ya está en uso.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }


    if(empty($nombre_err)){
        $sql = "UPDATE tipo_asistencia SET nombre_tipo=? WHERE id_tipo_asistencia=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $param_nombre, $param_id);
            
            $param_nombre = $nombre_tipo;
            $param_id = $id_tipo_asistencia;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_tipo_asistencia.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización. ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    }
    
} else {
    // PETICIÓN GET (Carga de datos)
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_tipo_asistencia = trim($_GET["id"]);
        
        $sql = "SELECT nombre_tipo FROM tipo_asistencia WHERE id_tipo_asistencia = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_tipo_asistencia;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $nombre_tipo = $row["nombre_tipo"];
                    
                } else{
                    header("location: listar_tipo_asistencia.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_tipo_asistencia.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_tipo_asistencia" value="<?php echo htmlspecialchars($id_tipo_asistencia); ?>">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Definición del Tipo</legend>
                
                <div class="form-group">
                    <label>Nombre del Tipo</label>
                    <input type="text" name="nombre_tipo" class="form-control" value="<?php echo htmlspecialchars($nombre_tipo); ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>

            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_tipo_asistencia.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>