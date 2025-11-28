<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Entrenamiento";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_entrenamiento = "";
$fecha = $hora_inicio = $hora_fin = $lugar = $id_categoria = $descripcion = "";
$fecha_err = $hora_inicio_err = $hora_fin_err = $lugar_err = $categoria_err = "";

function obtenerCategorias($link) {
    $data = [];
    $sql = "SELECT id_categoria, nombre_categoria FROM categoria_equipo ORDER BY nombre_categoria";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

$categorias = obtenerCategorias($link);


if(isset($_POST["id_entrenamiento"]) && !empty($_POST["id_entrenamiento"])){
    // PROCESAMIENTO POST (Actualización)
    $id_entrenamiento = $_POST["id_entrenamiento"];
    
    if(empty(trim($_POST["fecha"]))){ $fecha_err = "Por favor, ingrese la fecha."; } else{ $fecha = trim($_POST["fecha"]); }
    if(empty(trim($_POST["hora_inicio"]))){ $hora_inicio_err = "Por favor, ingrese la hora de inicio."; } else{ $hora_inicio = trim($_POST["hora_inicio"]); }
    if(empty(trim($_POST["hora_fin"]))){ $hora_fin_err = "Por favor, ingrese la hora de fin."; } else{ $hora_fin = trim($_POST["hora_fin"]); }
    if(empty(trim($_POST["lugar"]))){ $lugar_err = "Por favor, ingrese el lugar."; } else{ $lugar = trim($_POST["lugar"]); }

    $id_categoria = $_POST["id_categoria"];
    if (empty($id_categoria)) { $categoria_err = "Debe seleccionar una categoría."; }

    $descripcion = trim($_POST["descripcion"]);
    
    // Validación adicional de horas
    if (empty($hora_inicio_err) && empty($hora_fin_err) && strtotime($hora_inicio) >= strtotime($hora_fin)) {
        $hora_fin_err = "La hora de fin debe ser posterior a la hora de inicio.";
    }

    if(empty($fecha_err) && empty($hora_inicio_err) && empty($hora_fin_err) && empty($lugar_err) && empty($categoria_err)){
        $sql = "UPDATE entrenamiento SET fecha=?, hora_inicio=?, hora_fin=?, lugar=?, id_categoria=?, descripcion=? WHERE id_entrenamiento=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssisi", $param_fecha, $param_inicio, $param_fin, $param_lugar, $param_categoria, $param_descripcion, $param_id);
            
            $param_fecha = $fecha;
            $param_inicio = $hora_inicio;
            $param_fin = $hora_fin;
            $param_lugar = $lugar;
            $param_categoria = $id_categoria;
            $param_descripcion = $descripcion;
            $param_id = $id_entrenamiento;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_entrenamiento.php");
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
        $id_entrenamiento = trim($_GET["id"]);
        
        $sql = "SELECT fecha, hora_inicio, hora_fin, lugar, id_categoria, descripcion FROM entrenamiento WHERE id_entrenamiento = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_entrenamiento;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $fecha = $row["fecha"];
                    $hora_inicio = $row["hora_inicio"];
                    $hora_fin = $row["hora_fin"];
                    $lugar = $row["lugar"];
                    $id_categoria = $row["id_categoria"];
                    $descripcion = $row["descripcion"];
                } else{
                    header("location: listar_entrenamiento.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_entrenamiento.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_entrenamiento" value="<?php echo htmlspecialchars($id_entrenamiento); ?>">
            <fieldset>
                <legend><i class="fas fa-clock"></i> Horario y Categoría</legend>
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" class="form-control" value="<?php echo htmlspecialchars($fecha); ?>">
                    <span class="text-danger"><?php echo $fecha_err; ?></span>
                </div>
                <div class="form-group-inline">
                    <div class="form-group">
                        <label>Hora de Inicio</label>
                        <input type="time" name="hora_inicio" class="form-control" value="<?php echo htmlspecialchars($hora_inicio); ?>">
                        <span class="text-danger"><?php echo $hora_inicio_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Hora de Fin</label>
                        <input type="time" name="hora_fin" class="form-control" value="<?php echo htmlspecialchars($hora_fin); ?>">
                        <span class="text-danger"><?php echo $hora_fin_err; ?></span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Categoría del Equipo</label>
                    <select name="id_categoria" class="form-control">
                        <option value="">-- Seleccione Categoría --</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['id_categoria']); ?>" <?php echo ($id_categoria == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $categoria_err; ?></span>
                </div>
            </fieldset>

            <fieldset>
                <legend><i class="fas fa-map-marker-alt"></i> Lugar y Foco</legend>
                <div class="form-group">
                    <label>Lugar del Entrenamiento</label>
                    <input type="text" name="lugar" class="form-control" value="<?php echo htmlspecialchars($lugar); ?>">
                    <span class="text-danger"><?php echo $lugar_err; ?></span>
                </div>
                <div class="form-group">
                    <label>Descripción / Foco (Opcional)</label>
                    <textarea name="descripcion" class="form-control"><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_entrenamiento.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php 

if (!isset($link) || !mysqli_ping($link)) {
} else 
{
    
}
include $ruta_base . 'TEMPORALES/footer.php'; 
?>