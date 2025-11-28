<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Registro de Asistencia";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_asistencia = "";
$id_jugador = $id_entrenamiento = $id_evento = $id_tipo_asistencia = "";
$jugador_err = $actividad_err = $tipo_err = "";

function obtenerJugadores($link) {
    $data = [];
    $sql = "SELECT id_jugador, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM jugador ORDER BY nombre_completo";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerTiposAsistencia($link) {
    $data = [];
    $sql = "SELECT id_tipo_asistencia, nombre_tipo FROM tipo_asistencia ORDER BY nombre_tipo";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerEntrenamientos($link) {
    $data = [];
    $sql = "SELECT id_entrenamiento, fecha, hora_inicio FROM entrenamiento ORDER BY fecha DESC, hora_inicio DESC LIMIT 50";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerEventos($link) {
    $data = [];
    $sql = "SELECT id_evento, nombre_evento, fecha_hora FROM evento ORDER BY fecha_hora DESC LIMIT 50";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

$jugadores = obtenerJugadores($link);
$tipos_asistencia = obtenerTiposAsistencia($link);
$entrenamientos = obtenerEntrenamientos($link);
$eventos = obtenerEventos($link);


if(isset($_POST["id_asistencia"]) && !empty($_POST["id_asistencia"])){
    
    $id_asistencia = $_POST["id_asistencia"];
    
    $id_jugador = trim($_POST["id_jugador"]);
    $id_tipo_asistencia = trim($_POST["id_tipo_asistencia"]);
    
    // Convertimos a NULL si está vacío
    $id_entrenamiento = empty($_POST["id_entrenamiento"]) ? NULL : (int)$_POST["id_entrenamiento"];
    $id_evento = empty($_POST["id_evento"]) ? NULL : (int)$_POST["id_evento"];

    if(empty($id_jugador)) { $jugador_err = "Debe seleccionar un jugador."; }

    if(empty($id_tipo_asistencia)) { $tipo_err = "Debe seleccionar un tipo de asistencia."; }

    if ($id_entrenamiento === NULL && $id_evento === NULL) {
        $actividad_err = "Debe seleccionar un Entrenamiento O un Evento.";
    } elseif ($id_entrenamiento !== NULL && $id_evento !== NULL) {
        $actividad_err = "Solo puede seleccionar UN Entrenamiento O UN Evento, no ambos.";
    }


    if(empty($jugador_err) && empty($tipo_err) && empty($actividad_err)){
        
        // Si el valor es NULL, lo convertimos a 0 para que mysqli_stmt_bind_param con "i" no falle.
        // ADVERTENCIA: Esto funcionará solo si 0 es interpretado como NULL por la columna INT en la BD, 
        // o si sabes que 0 no es un ID válido para entrenamiento/evento.
        $param_entrenamiento = ($id_entrenamiento === NULL) ? 0 : $id_entrenamiento;
        $param_evento = ($id_evento === NULL) ? 0 : $id_evento;

        $sql = "UPDATE asistencia SET id_jugador=?, id_entrenamiento=?, id_evento=?, id_tipo_asistencia=? WHERE id_asistencia=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            // Usamos "iiiii" asumiendo que los campos en la BD son INT
            mysqli_stmt_bind_param($stmt, "iiiii", $param_jugador, $param_entrenamiento, $param_evento, $param_tipo, $param_id);
            
            $param_jugador = $id_jugador;
            $param_tipo = $id_tipo_asistencia;
            $param_id = $id_asistencia;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_asistencia.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización. ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);

} else {
    
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_asistencia = trim($_GET["id"]);
        
        $sql = "SELECT id_jugador, id_entrenamiento, id_evento, id_tipo_asistencia FROM asistencia WHERE id_asistencia = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_asistencia;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $id_jugador = $row["id_jugador"];
                    $id_entrenamiento = $row["id_entrenamiento"];
                    $id_evento = $row["id_evento"];
                    $id_tipo_asistencia = $row["id_tipo_asistencia"];
                    
                } else{
                    header("location: listar_asistencia.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link); 
    } else{
        header("location: listar_asistencia.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_asistencia" value="<?php echo htmlspecialchars($id_asistencia); ?>">
            <fieldset>
                <legend><i class="fas fa-user-check"></i> Edición de Asistencia</legend>
                
                <div class="form-group">
                    <label>Jugador</label>
                    <select name="id_jugador" class="form-control">
                        <option value="">-- Seleccione Jugador --</option>
                        <?php foreach($jugadores as $jug): ?>
                            <option value="<?php echo htmlspecialchars($jug['id_jugador']); ?>" <?php echo ($id_jugador == $jug['id_jugador']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jug['nombre_completo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $jugador_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Tipo de Asistencia</label>
                    <select name="id_tipo_asistencia" class="form-control">
                        <option value="">-- Seleccione Tipo --</option>
                        <?php foreach($tipos_asistencia as $tipo): ?>
                            <option value="<?php echo htmlspecialchars($tipo['id_tipo_asistencia']); ?>" <?php echo ($id_tipo_asistencia == $tipo['id_tipo_asistencia']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo['nombre_tipo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $tipo_err; ?></span>
                </div>
                
                <p class="help-text">**Importante:** Seleccione SOLO UN tipo de actividad.</p>
                
                <div class="form-group">
                    <label>Actividad: Entrenamiento</label>
                    <select name="id_entrenamiento" class="form-control">
                        <option value="">-- No aplicar a Entrenamiento --</option>
                        <?php foreach($entrenamientos as $ent): ?>
                            <option value="<?php echo htmlspecialchars($ent['id_entrenamiento']); ?>" <?php echo ($id_entrenamiento == $ent['id_entrenamiento']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars("ID {$ent['id_entrenamiento']} - Fecha: " . date('d/m/Y', strtotime($ent['fecha'])) . " ({$ent['hora_inicio']})"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Actividad: Evento</label>
                    <select name="id_evento" class="form-control">
                        <option value="">-- No aplicar a Evento --</option>
                        <?php foreach($eventos as $eve): ?>
                            <option value="<?php echo htmlspecialchars($eve['id_evento']); ?>" <?php echo ($id_evento == $eve['id_evento']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars("ID {$eve['id_evento']} - {$eve['nombre_evento']} (" . date('d/m/Y H:i', strtotime($eve['fecha_hora'])) . ")"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span class="text-danger"><?php echo $actividad_err; ?></span>

            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_asistencia.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>