<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Rol del Sistema";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_rol = "";
$nombre_rol = "";
$nombre_err = "";

if(isset($_POST["id_rol"]) && !empty($_POST["id_rol"])){
    
    $id_rol = $_POST["id_rol"];
    
    $nombre_rol = trim($_POST["nombre_rol"]);
    if(empty($nombre_rol)) { 
        $nombre_err = "Ingrese el nombre del rol."; 
    } else {
        $sql_check = "SELECT id_rol FROM rol WHERE nombre_rol = ? AND id_rol <> ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "si", $param_nombre, $param_id_actual);
            $param_nombre = $nombre_rol;
            $param_id_actual = $id_rol;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_err = "Este nombre de rol ya está en uso por otro registro.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_err)){
        $sql = "UPDATE rol SET nombre_rol=? WHERE id_rol=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $param_nombre, $param_id);
            
            $param_nombre = $nombre_rol;
            $param_id = $id_rol;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_roles.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización. ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    }
    
} else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_rol = trim($_GET["id"]);
        
        $sql = "SELECT nombre_rol FROM rol WHERE id_rol = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_rol;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $nombre_rol = $row["nombre_rol"];
                    
                } else{
                    header("location: listar_roles.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_roles.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_rol" value="<?php echo htmlspecialchars($id_rol); ?>">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Definición del Rol</legend>
                
                <div class="form-group">
                    <label>Nombre del Rol</label>
                    <input type="text" name="nombre_rol" class="form-control" value="<?php echo htmlspecialchars($nombre_rol); ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>

                </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_roles.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>