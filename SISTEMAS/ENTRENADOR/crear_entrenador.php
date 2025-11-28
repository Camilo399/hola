<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Añadir Nuevo Entrenador";
include $ruta_base . 'TEMPORALES/header.php'; 

$documento_id = $nombre = $apellido = $telefono = "";
$documento_id_err = $nombre_err = $apellido_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["documento_id"]))){
        $documento_id_err = "Por favor, ingrese el Documento de Identidad.";
    } else{
        $documento_id = trim($_POST["documento_id"]);
    }
    
    if(empty(trim($_POST["nombre"]))){
        $nombre_err = "Por favor, ingrese el nombre.";
    } else{
        $nombre = trim($_POST["nombre"]);
    }
    
    if(empty(trim($_POST["apellido"]))){
        $apellido_err = "Por favor, ingrese el apellido.";
    } else{
        $apellido = trim($_POST["apellido"]);
    }

    $telefono = trim($_POST["telefono"]);
    
    if(empty($documento_id_err) && empty($nombre_err) && empty($apellido_err)){
        
        $sql = "INSERT INTO entrenador (documento_id, nombre, apellido, telefono) VALUES (?, ?, ?, ?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssss", $param_documento_id, $param_nombre, $param_apellido, $param_telefono);
            
            $param_documento_id = $documento_id;
            $param_nombre = $nombre;
            $param_apellido = $apellido;
            $param_telefono = $telefono;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_entrenador.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Algo salió mal. Por favor, inténtelo de nuevo.</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    
    mysqli_close($link);
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-user-plus"></i> <?php echo $titulo; ?></h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Datos Personales del Entrenador</legend>
                
                <div class="form-group">
                    <label>Documento ID</label>
                    <input type="text" name="documento_id" class="form-control <?php echo (!empty($documento_id_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($documento_id); ?>" required>
                    <span class="text-danger"><?php echo $documento_id_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($nombre); ?>" required>
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" class="form-control <?php echo (!empty($apellido_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($apellido); ?>" required>
                    <span class="text-danger"><?php echo $apellido_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Teléfono (Opcional)</label>
                    <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($telefono); ?>">
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Entrenador</button>
                <a href="listar_entrenador.php" class="btn-default"><i class="fas fa-times-circle"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>