<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Tipo de Pago";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_tipo_pago = "";
$nombre_tipo_pago = "";
$nombre_tipo_pago_err = "";

if(isset($_POST["id_tipo_pago"]) && !empty($_POST["id_tipo_pago"])){
    
    $id_tipo_pago = $_POST["id_tipo_pago"];
    
    if(empty(trim($_POST["nombre_tipo_pago"]))){
        $nombre_tipo_pago_err = "Por favor, ingrese el nombre del tipo de pago.";
    } else{
        $nombre_tipo_pago = trim($_POST["nombre_tipo_pago"]);
        
        $sql_check = "SELECT id_tipo_pago FROM tipo_pago WHERE nombre_tipo_pago = ? AND id_tipo_pago <> ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "si", $param_nombre, $param_id_actual);
            $param_nombre = $nombre_tipo_pago;
            $param_id_actual = $id_tipo_pago;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_tipo_pago_err = "Este tipo de pago ya existe en otro registro.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_tipo_pago_err)){
        $sql = "UPDATE tipo_pago SET nombre_tipo_pago=? WHERE id_tipo_pago=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $param_nombre, $param_id);
            $param_nombre = $nombre_tipo_pago;
            $param_id = $id_tipo_pago;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_tipo_pago.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización.</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);

} else {
    // PETICIÓN GET (Carga de datos)
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_tipo_pago = trim($_GET["id"]);
        
        $sql = "SELECT nombre_tipo_pago FROM tipo_pago WHERE id_tipo_pago = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_tipo_pago;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $nombre_tipo_pago = $row["nombre_tipo_pago"];
                } else{
                    header("location: listar_tipo_pago.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_tipo_pago.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_tipo_pago" value="<?php echo htmlspecialchars($id_tipo_pago); ?>">
            <fieldset>
                <legend><i class="fas fa-clipboard-list"></i> Detalle del Tipo de Pago</legend>
                <div class="form-group">
                    <label>Nombre del Tipo de Pago</label>
                    <input type="text" name="nombre_tipo_pago" class="form-control" value="<?php echo htmlspecialchars($nombre_tipo_pago); ?>">
                    <span class="text-danger"><?php echo $nombre_tipo_pago_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_tipo_pago.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>