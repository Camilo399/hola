<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Categoría";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_categoria = "";
$nombre_categoria = "";
$nombre_categoria_err = "";

if(isset($_POST["id_categoria"]) && !empty($_POST["id_categoria"])){
    $id_categoria = $_POST["id_categoria"];
    
    if(empty(trim($_POST["nombre_categoria"]))){
        $nombre_categoria_err = "Por favor, ingrese el nombre de la categoría.";
    } else{
        $nombre_categoria = trim($_POST["nombre_categoria"]);
        
        $sql_check = "SELECT id_categoria FROM categoria_equipo WHERE nombre_categoria = ? AND id_categoria <> ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "si", $param_nombre, $param_id_actual);
            $param_nombre = $nombre_categoria;
            $param_id_actual = $id_categoria;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_categoria_err = "Esta categoría ya existe en otro registro.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_categoria_err)){
        $sql = "UPDATE categoria_equipo SET nombre_categoria=? WHERE id_categoria=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "si", $param_nombre, $param_id);
            $param_nombre = $nombre_categoria;
            $param_id = $id_categoria;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_categoria.php");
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
        $id_categoria = trim($_GET["id"]);
        
        $sql = "SELECT nombre_categoria FROM categoria_equipo WHERE id_categoria = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_categoria;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $nombre_categoria = $row["nombre_categoria"];
                } else{
                    header("location: listar_categoria.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_categoria.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_categoria" value="<?php echo htmlspecialchars($id_categoria); ?>">
            <fieldset>
                <legend><i class="fas fa-tag"></i> Detalle de la Categoría</legend>
                <div class="form-group">
                    <label>Nombre de la Categoría</label>
                    <input type="text" name="nombre_categoria" class="form-control" value="<?php echo htmlspecialchars($nombre_categoria); ?>">
                    <span class="text-danger"><?php echo $nombre_categoria_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_categoria.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>