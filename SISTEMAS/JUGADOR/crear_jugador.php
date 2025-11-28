<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Registrar Nuevo Jugador";
include $ruta_base . 'TEMPORALES/header.php'; 

$nombre = $apellido = $documento_identidad = $fecha_nacimiento = $telefono_contacto = $id_categoria = $id_estado_jugador = "";
$nombre_err = $apellido_err = $documento_identidad_err = $fecha_nacimiento_err = $telefono_contacto_err = $categoria_err = "";

function obtenerDatos($link, $tabla, $id_col, $nombre_col) {
    $data = [];
    $sql = "SELECT $id_col, $nombre_col FROM $tabla ORDER BY $nombre_col";
    if($result = mysqli_query($link, $sql)){
        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

$categorias = obtenerDatos($link, 'categoria_equipo', 'id_categoria', 'nombre_categoria');
$estados = obtenerDatos($link, 'estado_jugador', 'id_estado_jugador', 'nombre_estado');


if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["nombre"]))){ $nombre_err = "Por favor, ingrese el nombre."; } else{ $nombre = trim($_POST["nombre"]); }
    if(empty(trim($_POST["apellido"]))){ $apellido_err = "Por favor, ingrese el apellido."; } else{ $apellido = trim($_POST["apellido"]); }

    if(empty(trim($_POST["documento_identidad"]))){
        $documento_identidad_err = "Por favor, ingrese el documento de identidad.";
    } else { 
        $documento_identidad = trim($_POST["documento_identidad"]);
    }

    if(empty(trim($_POST["fecha_nacimiento"]))){ $fecha_nacimiento_err = "Por favor, ingrese la fecha de nacimiento."; } else{ $fecha_nacimiento = trim($_POST["fecha_nacimiento"]); }

    if(empty(trim($_POST["telefono_contacto"]))){ 
        $telefono_contacto_err = "Por favor, ingrese el teléfono.";     
    } elseif(!preg_match('/^[0-9\s\-\(\)]+$/', trim($_POST["telefono_contacto"]))){ 
        $telefono_contacto_err = "Formato de teléfono inválido.";
    } else{ $telefono_contacto = trim($_POST["telefono_contacto"]); }

    $id_categoria = $_POST["id_categoria"];
    $id_estado_jugador = $_POST["id_estado_jugador"];
    if (empty($id_categoria)) { $categoria_err = "Debe seleccionar una categoría."; }


    if(empty($nombre_err) && empty($apellido_err) && empty($documento_identidad_err) && empty($fecha_nacimiento_err) && empty($telefono_contacto_err) && empty($categoria_err)){
        $sql = "INSERT INTO jugador (nombre, apellido, documento_identidad, fecha_nacimiento, telefono_contacto, id_categoria, id_estado_jugador) VALUES (?, ?, ?, ?, ?, ?, ?)";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sssssii", $param_nombre, $param_apellido, $param_documento, $param_fecha, $param_telefono, $param_categoria, $param_estado);
            
            $param_nombre = $nombre;
            $param_apellido = $apellido;
            $param_documento = $documento_identidad;
            $param_fecha = $fecha_nacimiento;
            $param_telefono = $telefono_contacto;
            $param_categoria = $id_categoria;
            $param_estado = $id_estado_jugador;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_jugador.php");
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
        <h2><i class="fas fa-user-plus"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <fieldset>
                <legend><i class="fas fa-address-card"></i> Datos Personales</legend>
                
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo $nombre; ?>">
                    <span class="text-danger"><?php echo $nombre_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" class="form-control" value="<?php echo $apellido; ?>">
                    <span class="text-danger"><?php echo $apellido_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Documento de Identidad</label>
                    <input type="text" name="documento_identidad" class="form-control" value="<?php echo $documento_identidad; ?>">
                    <span class="text-danger"><?php echo $documento_identidad_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo $fecha_nacimiento; ?>">
                    <span class="text-danger"><?php echo $fecha_nacimiento_err; ?></span>
                </div>
                
            </fieldset>

            <fieldset>
                <legend><i class="fas fa-futbol"></i> Datos Deportivos y Contacto</legend>
                
                <div class="form-group">
                    <label>Categoría del Equipo</label>
                    <select name="id_categoria" class="form-control">
                        <option value="">-- Seleccione Categoría --</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($id_categoria == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $categoria_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Estado del Jugador</label>
                    <select name="id_estado_jugador" class="form-control">
                        <?php foreach($estados as $est): ?>
                            <option value="<?php echo $est['id_estado_jugador']; ?>" <?php echo ($id_estado_jugador == $est['id_estado_jugador'] || (!$_POST && $est['id_estado_jugador'] == 1)) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($est['nombre_estado']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Teléfono de Contacto</label>
                    <input type="text" name="telefono_contacto" class="form-control" value="<?php echo $telefono_contacto; ?>">
                    <span class="text-danger"><?php echo $telefono_contacto_err; ?></span>
                </div>
                
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Jugador</button>
                <a href="listar_jugador.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>