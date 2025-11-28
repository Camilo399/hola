<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Crear Nuevo Tipo de Asistencia";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_tipo = "";
$nombre_err = "";


if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // 1. Validar Nombre del Tipo
    $nombre_tipo = trim($_POST["nombre_tipo"]);
    if(empty($nombre_tipo)) { 
        $nombre_err = "Ingrese el nombre del tipo de asistencia."; 
    } else {
        // Verificar si el nombre ya existe
        $sql_check = "SELECT id_tipo_asistencia FROM tipo_asistencia WHERE nombre_tipo = ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "s", $param_nombre);
            $param_nombre = $nombre_tipo;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_err = "Este tipo de asistencia ya existe.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }


    if(empty($nombre_err)){
        // Insertar en la tabla tipo_asistencia
        $sql = "INSERT INTO tipo_asistencia (nombre_tipo) VALUES (?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_nombre);
            
            $param_nombre = $nombre_tipo;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_tipo_asistencia.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de inserción. ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-plus-square"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Nuevo Tipo</legend>
                
                <div class="form-group">
                    <label>Nombre del Tipo (Ej: Presente, Ausente, Tarde)</label>
                    <input type="text" name="nombre_tipo" class="form-control" value="<?php echo htmlspecialchars($nombre_tipo); ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>

            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Crear Tipo</button>
                <a href="listar_tipo_asistencia.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>