<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Crear Nuevo Rol";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_rol = "";
$nombre_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $nombre_rol = trim($_POST["nombre_rol"]);
    if(empty($nombre_rol)) { 
        $nombre_err = "Ingrese el nombre del rol."; 
    } else {
        $sql_check = "SELECT id_rol FROM rol WHERE nombre_rol = ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "s", $param_nombre);
            $param_nombre = $nombre_rol;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_err = "Este nombre de rol ya existe.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_err)){
        $sql = "INSERT INTO rol (nombre_rol) VALUES (?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_nombre);
            
            $param_nombre = $nombre_rol;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_roles.php");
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
                <legend><i class="fas fa-info-circle"></i> Definición del Rol</legend>
                
                <div class="form-group">
                    <label>Nombre del Rol</label>
                    <input type="text" name="nombre_rol" class="form-control" value="<?php echo htmlspecialchars($nombre_rol); ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>
                
                </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Crear Rol</button>
                <a href="listar_roles.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>