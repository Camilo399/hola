<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Editar Jugador";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_jugador = $nombre = $apellido = $documento_identidad = $fecha_nacimiento = $telefono_contacto = $id_categoria = $id_estado_jugador = "";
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


if(isset($_POST["id_jugador"]) && !empty($_POST["id_jugador"])){
    $id_jugador = $_POST["id_jugador"];
    
    if(empty(trim($_POST["nombre"]))){ $nombre_err = "Por favor, ingrese el nombre."; } else{ $nombre = trim($_POST["nombre"]); }
    if(empty(trim($_POST["apellido"]))){ $apellido_err = "Por favor, ingrese el apellido."; } else{ $apellido = trim($_POST["apellido"]); }
    
    if(empty(trim($_POST["documento_identidad"]))){ 
        $documento_identidad_err = "Por favor, ingrese el documento de identidad.";
    } else{ 
        $documento_identidad = trim($_POST["documento_identidad"]); 
    }
    
    if(empty(trim($_POST["fecha_nacimiento"]))){ $fecha_nacimiento_err = "Por favor, ingrese la fecha de nacimiento."; } else{ $fecha_nacimiento = trim($_POST["fecha_nacimiento"]); }
    
    if(empty(trim($_POST["telefono_contacto"]))){ $telefono_contacto_err = "Por favor, ingrese el teléfono.";     
    } elseif(!preg_match('/^[0-9\s\-\(\)]+$/', trim($_POST["telefono_contacto"]))){ $telefono_contacto_err = "Formato de teléfono inválido.";
    } else{ $telefono_contacto = trim($_POST["telefono_contacto"]); }
    
    $id_categoria = $_POST["id_categoria"];
    $id_estado_jugador = $_POST["id_estado_jugador"];
    if (empty($id_categoria)) { $categoria_err = "Debe seleccionar una categoría."; }

    if(empty($nombre_err) && empty($apellido_err) && empty($documento_identidad_err) && empty($fecha_nacimiento_err) && empty($telefono_contacto_err) && empty($categoria_err)){
        
        $sql = "UPDATE jugador SET nombre=?, apellido=?, documento_identidad=?, fecha_nacimiento=?, telefono_contacto=?, id_categoria=?, id_estado_jugador=? WHERE id_jugador=?";
          
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sssssiii", $param_nombre, $param_apellido, $param_documento, $param_fecha, $param_telefono, $param_categoria, $param_estado, $param_id);
            
            $param_nombre = $nombre;
            $param_apellido = $apellido;
            $param_documento = $documento_identidad;
            $param_fecha = $fecha_nacimiento;
            $param_telefono = $telefono_contacto;
            $param_categoria = $id_categoria;
            $param_estado = $id_estado_jugador;
            $param_id = $id_jugador;
            
            if(mysqli_stmt_execute($stmt)){
                header("location: listar_jugador.php");
                exit();
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de actualización.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);

    }

} else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id_jugador = trim($_GET["id"]);
        
        $sql = "SELECT nombre, apellido, documento_identidad, fecha_nacimiento, telefono_contacto, id_categoria, id_estado_jugador FROM jugador WHERE id_jugador = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id_jugador;
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    $nombre = $row["nombre"];
                    $apellido = $row["apellido"];
                    $documento_identidad = $row["documento_identidad"];
                    $fecha_nacimiento = $row["fecha_nacimiento"];
                    $telefono_contacto = $row["telefono_contacto"];
                    $id_categoria = $row["id_categoria"];
                    $id_estado_jugador = $row["id_estado_jugador"];
                } else{
                    header("location: listar_jugador.php");
                    exit();
                }
            } else{
                echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> Oops! Algo salió mal al cargar los datos.</div>';
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($link);
    } else{
        header("location: listar_jugador.php");
        exit();
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-edit"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <input type="hidden" name="id_jugador" value="<?php echo $id_jugador; ?>">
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
                            <option value="<?php echo $est['id_estado_jugador']; ?>" <?php echo ($id_estado_jugador == $est['id_estado_jugador']) ? 'selected' : ''; ?>>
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
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                <a href="listar_jugador.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>