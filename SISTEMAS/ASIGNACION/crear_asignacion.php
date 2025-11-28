<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Asignar Entrenador a Categoría";
include $ruta_base . 'TEMPORALES/header.php'; 

$id_entrenador = $id_categoria = "";
$entrenador_err = $categoria_err = $asignacion_err = "";

function obtenerEntrenadores($link) {
    $data = [];
    $sql = "SELECT id_entrenador, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM entrenador ORDER BY nombre_completo";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

function obtenerCategorias($link) {
    $data = [];
    $sql = "SELECT id_categoria, nombre_categoria FROM categoria_equipo ORDER BY nombre_categoria";
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

$entrenadores = obtenerEntrenadores($link);
$categorias = obtenerCategorias($link);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id_entrenador = trim($_POST["id_entrenador"]);
    $id_categoria = trim($_POST["id_categoria"]);

    if (empty($id_entrenador)) { $entrenador_err = "Debe seleccionar un entrenador."; }
    if (empty($id_categoria)) { $categoria_err = "Debe seleccionar una categoría."; }

    if (empty($entrenador_err) && empty($categoria_err)) {
        
        $sql_check = "SELECT id_entrenador FROM asignacion_entrenador WHERE id_categoria = ?";
        if ($stmt_check = mysqli_prepare($link, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "i", $param_categoria);
            $param_categoria = $id_categoria;
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                $asignacion_err = "Esta categoría ya tiene un entrenador asignado. Debe eliminar la asignación anterior primero.";
            }
            mysqli_stmt_close($stmt_check);
        } else {
            $asignacion_err = "Error interno al verificar la asignación."; 
        }

        if (empty($asignacion_err)) {
            $sql = "INSERT INTO asignacion_entrenador (id_entrenador, id_categoria, fecha_asignacion) VALUES (?, ?, CURDATE())";
              
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ii", $param_entrenador, $param_categoria);
                
                $param_entrenador = $id_entrenador;
                $param_categoria = $id_categoria;
                
                if (mysqli_stmt_execute($stmt)) {
                    header("location: listar_asignacion.php");
                    exit();
                } else {
                    echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta de inserción. ' . mysqli_error($link) . '</div>';
                }
            } else {
                 echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo preparar la consulta de inserción. ' . mysqli_error($link) . '</div>';
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-plus"></i> <?php echo $titulo; ?></h2>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="crud-form">
            <?php if (!empty($asignacion_err)): ?>
                <div class="alert-warning"><i class="fas fa-exclamation-circle"></i> <?php echo $asignacion_err; ?></div>
            <?php endif; ?>
            
            <fieldset>
                <legend><i class="fas fa-link"></i> Vínculo Entrenador-Categoría</legend>
                
                <div class="form-group">
                    <label>Seleccionar Entrenador</label>
                    <select name="id_entrenador" class="form-control <?php echo (!empty($entrenador_err)) ? 'is-invalid' : ''; ?>">
                        <option value="">-- Seleccione Entrenador --</option>
                        <?php foreach ($entrenadores as $ent): ?>
                            <option value="<?php echo htmlspecialchars($ent['id_entrenador']); ?>" <?php echo ($id_entrenador == $ent['id_entrenador']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ent['nombre_completo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $entrenador_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Seleccionar Categoría</label>
                    <select name="id_categoria" class="form-control <?php echo (!empty($categoria_err)) ? 'is-invalid' : ''; ?>">
                        <option value="">-- Seleccione Categoría --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['id_categoria']); ?>" <?php echo ($id_categoria == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger"><?php echo $categoria_err; ?></span>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><i class="fas fa-link"></i> Asignar</button>
                <a href="listar_asignacion.php" class="btn-default"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </main>
</div>

<?php 
mysqli_close($link);
include $ruta_base . 'TEMPORALES/footer.php'; 
?>