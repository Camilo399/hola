<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Registrar Asistencia Manual";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_jugador = $id_entrenamiento = $id_evento = $id_tipo_asistencia = "";
$jugador_err = $actividad_err = $tipo_err = "";

function obtenerJugadores($link) {
    $data = [];
    $sql = "SELECT id_jugador, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM jugador ORDER BY nombre_completo";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerTiposAsistencia($link) {
    $data = [];
    $sql = "SELECT id_tipo_asistencia, nombre_tipo FROM tipo_asistencia ORDER BY nombre_tipo";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerEntrenamientos($link) {
    $data = [];
    $sql = "SELECT id_entrenamiento, fecha, hora_inicio FROM entrenamiento ORDER BY fecha DESC, hora_inicio DESC LIMIT 20";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerEventos($link) {
    $data = [];
    $sql = "SELECT id_evento, nombre_evento, fecha_hora FROM evento ORDER BY fecha_hora DESC LIMIT 20";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id_jugador = trim($_POST["id_jugador"]);
    $id_tipo_asistencia = trim($_POST["id_tipo_asistencia"]);
    
    $id_entrenamiento = empty($_POST["id_entrenamiento"]) ? NULL : (int)$_POST["id_entrenamiento"];
    $id_evento = empty($_POST["id_evento"]) ? NULL : (int)$_POST["id_evento"];

    if (empty($id_jugador)) { $jugador_err = "Debe seleccionar un jugador."; }
    if (empty($id_tipo_asistencia)) { $tipo_err = "Debe seleccionar un tipo de asistencia."; }

    if ($id_entrenamiento === NULL && $id_evento === NULL) {
        $actividad_err = "Debe seleccionar un Entrenamiento O un Evento.";
    } elseif ($id_entrenamiento !== NULL && $id_evento !== NULL) {
        $actividad_err = "Solo puede seleccionar UN Entrenamiento O UN Evento, no ambos.";
    }

    if (empty($jugador_err) && empty($tipo_err) && empty($actividad_err)) {
        
        $sql = "INSERT INTO asistencia (id_jugador, id_entrenamiento, id_evento, id_tipo_asistencia) VALUES (?, ?, ?, ?)";
          
        if ($stmt = mysqli_prepare($link, $sql)) {
            
            $param_jugador = (int)$id_jugador;
            $param_tipo = (int)$id_tipo_asistencia;

            $entrenamiento_bind = ($id_entrenamiento === NULL) ? NULL : (string)$id_entrenamiento;
            $evento_bind = ($id_evento === NULL) ? NULL : (string)$id_evento;

            mysqli_stmt_bind_param($stmt, "isis", $param_jugador, $entrenamiento_bind, $evento_bind, $param_tipo);
            
            if (mysqli_stmt_execute($stmt)) {
                header("location: listar_asistencia.php");
                exit();
            } else {
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta. Revise el log. ' . mysqli_error($link) . '</div>';
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-plus"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-user-check"></i> Registro de Asistencia</legend>
                
                <div class="form-group">
                    <label>Jugador</label>
                    <select name="id_jugador" class="form-control <?php echo (!empty($jugador_err)) ? 'is-invalid' : ''; ?>">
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
                    <select name="id_tipo_asistencia" class="form-control <?php echo (!empty($tipo_err)) ? 'is-invalid' : ''; ?>">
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
                    <select name="id_entrenamiento" class="form-control <?php echo (!empty($actividad_err)) ? 'is-invalid' : ''; ?>">
                        <option value="">-- No aplicar a Entrenamiento --</option>
                        <?php foreach($entrenamientos as $ent): ?>
                            <option value="<?php echo htmlspecialchars($ent['id_entrenamiento']); ?>" <?php echo ($id_entrenamiento !== NULL && (int)$id_entrenamiento === (int)$ent['id_entrenamiento']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars("ID {$ent['id_entrenamiento']} - Fecha: " . date('d/m/Y', strtotime($ent['fecha'])) . " ({$ent['hora_inicio']})"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Actividad: Evento</label>
                    <select name="id_evento" class="form-control <?php echo (!empty($actividad_err)) ? 'is-invalid' : ''; ?>">
                        <option value="">-- No aplicar a Evento --</option>
                        <?php foreach($eventos as $eve): ?>
                            <option value="<?php echo htmlspecialchars($eve['id_evento']); ?>" <?php echo ($id_evento !== NULL && (int)$id_evento === (int)$eve['id_evento']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars("ID {$eve['id_evento']} - {$eve['nombre_evento']} (" . date('d/m/Y H:i', strtotime($eve['fecha_hora'])) . ")"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $actividad_err; ?></span>
                </div>

            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Registrar Asistencia</button>
                <a href="listar_asistencia.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php 
include $ruta_base . 'TEMPORALES/footer.php'; 
?>