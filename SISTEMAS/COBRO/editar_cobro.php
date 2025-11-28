<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Editar Registro de Pago";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_pago = "";
$id_jugador = $id_tipo_pago = $monto = $fecha_pago = $periodo_cubierto = "";
$jugador_err = $tipo_pago_err = $monto_err = $fecha_pago_err = "";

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

function obtenerTiposPago($link) {
    $data = [];
    $sql = "SELECT id_tipo_pago, nombre_pago FROM tipo_pago ORDER BY nombre_pago";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

$jugadores = obtenerJugadores($link);
$tipos_pago = obtenerTiposPago($link);


if(isset($_POST["id_pago"]) && !empty($_POST["id_pago"])){
    
    $id_pago = $_POST["id_pago"];
    
    $id_jugador = trim($_POST["id_jugador"]);
    if(empty($id_jugador)) { $jugador_err = "Debe seleccionar el jugador."; }

    $id_tipo_pago = trim($_POST["id_tipo_pago"]);
    if(empty($id_tipo_pago)) { $tipo_pago_err = "Debe seleccionar el tipo de pago."; }

    $monto = trim($_POST["monto"]);
    if(empty($monto) || !is_numeric($monto) || $monto <= 0) { 
        $monto_err = "Ingrese un monto válido y positivo."; 
    }
    
    $fecha_pago = trim($_POST["fecha_pago"]);
    if(empty($fecha_pago)) { $fecha_pago_err = "Ingrese la fecha del pago."; }

    $periodo_cubierto = trim($_POST["periodo_cubierto"]);

    if(empty($jugador_err) && empty($tipo_pago_err) && empty($monto_err) && empty($fecha_pago_err)){
        
        $sql = "UPDATE pago SET id_jugador=?, id_tipo_pago=?, monto=?, fecha_pago=?, periodo_cubierto=? WHERE id_pago=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            // Modificado a 'iidsdi' asumiendo que periodo_cubierto es STRING ('s')
            mysqli_stmt_bind_param($stmt, "iidsii", $param_jugador, $param_tipo, $param_monto, $param_fecha, $param_periodo, $param_id);
            
            $param_jugador = $id_jugador;
            $param_tipo = $id_tipo_pago;
            $param_monto = $monto;
            $param_fecha = $fecha_pago;
            $param_periodo = $periodo_cubierto;
            $param_id = $id_pago;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_cobro.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización. ' . mysqli_error($link) . '</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    }
    
} else {
    
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_pago = trim($_GET["id"]);
        
        $sql = "SELECT id_jugador, id_tipo_pago, monto, fecha_pago, periodo_cubierto FROM pago WHERE id_pago = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_pago;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $id_jugador = $row["id_jugador"];
                    $id_tipo_pago = $row["id_tipo_pago"];
                    $monto = $row["monto"];
                    $fecha_pago = $row["fecha_pago"];
                    $periodo_cubierto = $row["periodo_cubierto"];
                    
                } else{
                    header("location: listar_cobro.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_cobro.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_pago" value="<?php echo htmlspecialchars($id_pago); ?>">
            <fieldset>
                <legend><i class="fas fa-user-tag"></i> Datos del Pago</legend>
                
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
                    <label>Tipo de Pago</label>
                    <select name="id_tipo_pago" class="form-control">
                        <option value="">-- Seleccione Tipo --</option>
                        <?php foreach($tipos_pago as $tipo): ?>
                            <option value="<?php echo htmlspecialchars($tipo['id_tipo_pago']); ?>" <?php echo ($id_tipo_pago == $tipo['id_tipo_pago']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo['nombre_pago']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $tipo_pago_err; ?></span>
                </div>
            </fieldset>

            <fieldset>
                <legend><i class="fas fa-calculator"></i> Detalles Financieros</legend>
                
                <div class="form-group">
                    <label>Monto ($)</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="<?php echo htmlspecialchars($monto); ?>">
                    <span class="text-danger"><?php echo $monto_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Fecha de Pago</label>
                    <input type="date" name="fecha_pago" class="form-control" value="<?php echo htmlspecialchars($fecha_pago); ?>">
                    <span class="text-danger"><?php echo $fecha_pago_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Periodo Cubierto (Ej: Mayo 2025)</label>
                    <input type="text" name="periodo_cubierto" class="form-control" value="<?php echo htmlspecialchars($periodo_cubierto); ?>">
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_cobro.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>