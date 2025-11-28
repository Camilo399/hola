<?php
require_once "../CONEXION/conexion.php";

$titulo = "Editar Entrenador";
include '../TEMPORALES/header.php'; 

$documento_id = $nombre = $apellido = $telefono = "";
$documento_id_err = $nombre_err = $apellido_err = "";
$id_entrenador = 0;

if(isset($_POST["id_entrenador"]) && !empty($_POST["id_entrenador"])){
    $id_entrenador = $_POST["id_entrenador"];
    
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
        
        // Se quita el campo id_usuario de la consulta y del bind_param
        $sql = "UPDATE entrenador SET documento_id=?, nombre=?, apellido=?, telefono=? WHERE id_entrenador=?";
         
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssi", $param_documento_id, $param_nombre, $param_apellido, $param_telefono, $param_id_entrenador);
            
            $param_documento_id = $documento_id;
            $param_nombre = $nombre;
            $param_apellido = $apellido;
            $param_telefono = $telefono;
            $param_id_entrenador = $id_entrenador;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_entrenador.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Algo salió mal al actualizar. Error: ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
} else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_entrenador = trim($_GET["id"]);
        
        // Se quita id_usuario de la consulta SELECT
        $sql = "SELECT documento_id, nombre, apellido, telefono FROM entrenador WHERE id_entrenador = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_entrenador;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $documento_id = $row["documento_id"];
                    $nombre = $row["nombre"];
                    $apellido = $row["apellido"];
                    $telefono = $row["telefono"];
                } else{
                    header("location: listar_entrenador.php");
                    exit();
                }
                
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Algo salió mal. Por favor, inténtelo de nuevo.</div>';
            }
        }
        mysqli_stmt_close($stmt);
    } else{
        header("location: listar_entrenador.php");
        exit();
    }
}
mysqli_close($link);
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Datos del Entrenador</legend>
                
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
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($telefono); ?>">
                </div>
            </fieldset>

            <div class="form-actions">
                <input type="hidden" name="id_entrenador" value="<?php echo $id_entrenador; ?>"/>
                <button type="submit" class="btn-primary"><i class="fas fa-sync-alt"></i> Actualizar Entrenador</button>
                <a href="listar_entrenador.php" class="btn-default"><i class="fas fa-times-circle"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include '../TEMPORALES/footer.php'; ?>