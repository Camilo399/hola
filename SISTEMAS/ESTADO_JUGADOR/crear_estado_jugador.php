<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Crear Nuevo Estado de Jugador";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_estado = "";
$nombre_estado_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["nombre_estado"]))){
        $nombre_estado_err = "Por favor, ingrese el nombre del estado.";
    } else{
        $nombre_estado = trim($_POST["nombre_estado"]);
        
        $sql_check = "SELECT id_estado_jugador FROM estado_jugador WHERE nombre_estado = ?";
        if($stmt_check = mysqli_prepare($link, $sql_check)){
            mysqli_stmt_bind_param($stmt_check, "s", $param_nombre);
            $param_nombre = $nombre_estado;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if(mysqli_stmt_num_rows($stmt_check) > 0){
                $nombre_estado_err = "Este estado ya existe.";
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    if(empty($nombre_estado_err)){
        $sql = "INSERT INTO estado_jugador (nombre_estado) VALUES (?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_nombre);
            $param_nombre = $nombre_estado;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_estado_jugador.php");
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
                <legend><i class="fas fa-clipboard-list"></i> Detalle del Estado</legend>
                <div class="form-group">
                    <label>Nombre del Estado</label>
                    <input type="text" name="nombre_estado" class="form-control" value="<?php echo $nombre_estado; ?>">
                    <span class="text-danger"><?php echo $nombre_estado_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Estado</button>
                <a href="listar_estado_jugador.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>