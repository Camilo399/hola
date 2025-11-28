<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Crear Nuevo Evento";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre_evento = $fecha_hora = $lugar = $id_categoria = "";
$nombre_err = $fecha_hora_err = $lugar_err = $categoria_err = "";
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
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre_evento = trim($_POST["nombre_evento"]);
    if(empty($nombre_evento)) { $nombre_err = "Ingrese el nombre del evento."; }
    $fecha_hora = trim($_POST["fecha_hora"]);
    if(empty($fecha_hora)) { $fecha_hora_err = "Ingrese la fecha y hora del evento."; }
    $lugar = trim($_POST["lugar"]);
    if(empty($lugar)) { $lugar_err = "Ingrese el lugar del evento."; }
    $id_categoria = trim($_POST["id_categoria"]);
    if(empty($id_categoria)) { $categoria_err = "Debe seleccionar una categoría."; }
    if(empty($nombre_err) && empty($fecha_hora_err) && empty($lugar_err) && empty($categoria_err)){
        $sql = "INSERT INTO evento (nombre_evento, fecha_hora, lugar, id_categoria) VALUES (?, ?, ?, ?)";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sssi", $param_nombre, $param_fecha_hora, $param_lugar, $param_categoria);
            $param_nombre = $nombre_evento;
            $param_fecha_hora = $fecha_hora;
            $param_lugar = $lugar;
            $param_categoria = $id_categoria;
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_eventos.php");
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
        <h2><i class="fas fa-plus"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-info-circle"></i> Datos del Evento</legend>
                
                <div class="form-group">
                    <label>Nombre del Evento</label>
                    <input type="text" name="nombre_evento" class="form-control" value="<?php echo htmlspecialchars($nombre_evento); ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Fecha y Hora</label>
                    <input type="datetime-local" name="fecha_hora" class="form-control" value="<?php echo htmlspecialchars($fecha_hora); ?>">
                    <span class="text-danger"><?php echo $fecha_hora_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Lugar</label>
                    <input type="text" name="lugar" class="form-control" value="<?php echo htmlspecialchars($lugar); ?>">
                    <span class="text-danger"><?php echo $lugar_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Categoría que Participa</label>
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

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Crear Evento</button>
                <a href="listar_eventos.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>