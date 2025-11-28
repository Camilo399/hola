<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Crear Nueva Categoría";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_categoria = "";
$nombre_categoria_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["nombre_categoria"]))){
        $nombre_categoria_err = "Por favor, ingrese el nombre de la categoría.";
    } else{
        $nombre_categoria = trim($_POST["nombre_categoria"]);
        
        $sql_check = "SELECT id_categoria FROM categoria_equipo WHERE nombre_categoria = ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "s", $param_nombre);
            $param_nombre = $nombre_categoria;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_categoria_err = "Esta categoría ya existe.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_categoria_err)){
        $sql = "INSERT INTO categoria_equipo (nombre_categoria) VALUES (?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_nombre);
            $param_nombre = $nombre_categoria;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_categoria.php");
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
                <legend><i class="fas fa-tag"></i> Detalle de la Categoría</legend>
                <div class="form-group">
                    <label>Nombre de la Categoría</label>
                    <input type="text" name="nombre_categoria" class="form-control" value="<?php echo htmlspecialchars($nombre_categoria); ?>">
                    <span class="text-danger"><?php echo $nombre_categoria_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Categoría</button>
                <a href="listar_categoria.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>