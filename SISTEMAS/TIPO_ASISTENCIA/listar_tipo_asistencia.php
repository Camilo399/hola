<?php
$ruta_base = '../'; 

require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Tipos de Asistencia";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_term = "";
$search_condition = "";

if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $search_term = trim($_GET['search_term']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_term) . "%";
    
    $search_condition = " WHERE nombre_tipo LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-tasks"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_tipo_asistencia.php" class="btn-primary">
                <i class="fas fa-plus"></i> Crear Nuevo Tipo
            </a>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_term" class="search-input" placeholder="Buscar por Nombre del Tipo..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_term)): ?>
                <a href="listar_tipo_asistencia.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT id_tipo_asistencia, nombre_tipo 
                FROM tipo_asistencia 
                " . $search_condition . "
                ORDER BY id_tipo_asistencia ASC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Nombre del Tipo</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            // Columna ID Eliminada
                            echo '<td data-label="Nombre">'. htmlspecialchars($row['nombre_tipo']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_tipo_asistencia.php?id=' . htmlspecialchars($row['id_tipo_asistencia']) . '" title="Editar Tipo" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_tipo_asistencia.php?id=' . htmlspecialchars($row['id_tipo_asistencia']) . '" title="Eliminar Tipo" class="btn-action delete" onclick="return confirm(\'ADVERTENCIA: ¿Estás seguro de que quieres eliminar este Tipo de Asistencia? Los registros de asistencia lo usan.\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron tipos de asistencia';
                if (!empty($search_term)) {
                    echo ' con el término de búsqueda "' . htmlspecialchars($search_term) . '"';
                }
                echo '.</div>';
            }
        } else{
            echo '<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> ERROR: No se pudo ejecutar la consulta. ' . mysqli_error($link) . '</div>';
        }
        
        mysqli_close($link);
        ?>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>