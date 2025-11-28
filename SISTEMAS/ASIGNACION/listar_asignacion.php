<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Asignaciones de Entrenadores";
include $ruta_base . 'TEMPORALES/header.php'; 

$sql_base = "SELECT 
    a.id_entrenador, 
    a.id_categoria,
    CONCAT(e.nombre, ' ', e.apellido) AS nombre_entrenador, 
    c.nombre_categoria
FROM asignacion_entrenador a
INNER JOIN entrenador e ON a.id_entrenador = e.id_entrenador
INNER JOIN categoria_equipo c ON a.id_categoria = c.id_categoria";

$search_query = "";
$where_clause = "";

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_term = mysqli_real_escape_string($link, trim($_GET['q']));
    $search_query = htmlspecialchars($search_term);

    $where_clause = " WHERE 
        a.id_entrenador = '{$search_term}' OR
        a.id_categoria = '{$search_term}' OR
        CONCAT(e.nombre, ' ', e.apellido) LIKE '%{$search_term}%' OR
        c.nombre_categoria LIKE '%{$search_term}%'";
}

$sql = $sql_base . $where_clause . " ORDER BY c.nombre_categoria ASC";
?>

<div class="content">
    <main class="dashboard-main">
        <div class="header-with-actions">
            <h2><i class="fas fa-user-tag"></i> <?php echo $titulo; ?></h2>
        </div>
        
        <div class="crud-actions">
            <a href="crear_asignacion.php" class="btn-primary">
                <i class="fas fa-plus"></i> Asignar Entrenador a Categoría
            </a>
        </div>
        
        <form method="GET" class="search-form">
            <input type="text" name="q" placeholder="Buscar por Entrenador, Categoría o ID..." value="<?php echo $search_query; ?>" class="search-input">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            <?php if (!empty($search_query)): ?>
                <a href="listar_asignacion.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>
        
        <?php
        if ($result = mysqli_query($link, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            // Columna ID eliminada
                            echo "<th>Entrenador Asignado</th>";
                            echo "<th>Categoría</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while ($row = mysqli_fetch_array($result)) { 
                        echo "<tr>";
                            // Dato ID eliminado
                            echo '<td data-label="Entrenador">'. htmlspecialchars($row['nombre_entrenador']) .'</td>';
                            echo '<td data-label="Categoría">'. htmlspecialchars($row['nombre_categoria']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="eliminar_asignacion.php?id_e=' . htmlspecialchars($row['id_entrenador']) . '&id_c=' . htmlspecialchars($row['id_categoria']) . '" title="Eliminar Asignación" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar esta asignación?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else {
                $message = !empty($search_query) ? 
                            'No se encontraron resultados para la búsqueda "' . $search_query . '".' : 
                            'No hay entrenadores asignados a categorías.';
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> ' . $message . '</div>';
            }
        } else {
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta. ' . mysqli_error($link) . '</div>';
        }
        
        mysqli_close($link);
        ?>
    </main>
</div>
<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>