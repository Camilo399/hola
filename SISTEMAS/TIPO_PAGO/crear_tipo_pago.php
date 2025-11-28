<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Crear Nuevo Tipo de Pago";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_tipo_pago = "";
$nombre_tipo_pago_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["nombre_tipo_pago"]))){
        $nombre_tipo_pago_err = "Por favor, ingrese el nombre del tipo de pago.";
    } else{
        $nombre_tipo_pago = trim($_POST["nombre_tipo_pago"]);
        
        $sql_check = "SELECT id_tipo_pago FROM tipo_pago WHERE nombre_tipo_pago = ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "s", $param_nombre);
            $param_nombre = $nombre_tipo_pago;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_tipo_pago_err = "Este tipo de pago ya existe.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_tipo_pago_err)){
        $sql = "INSERT INTO tipo_pago (nombre_tipo_pago) VALUES (?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_nombre);
            $param_nombre = $nombre_tipo_pago;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_tipo_pago.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de inserción.</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-plus"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-clipboard-list"></i> Detalle del Tipo de Pago</legend>
                <div class="form-group">
                    <label>Nombre del Tipo de Pago (Ej: Mensualidad, Inscripción)</label>
                    <input type="text" name="nombre_tipo_pago" class="form-control" value="<?php echo htmlspecialchars($nombre_tipo_pago); ?>">
                    <span class="text-danger"><?php echo $nombre_tipo_pago_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Tipo</button>
                <a href="listar_tipo_pago.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>