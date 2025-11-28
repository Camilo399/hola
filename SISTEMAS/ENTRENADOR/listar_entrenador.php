<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Gestión de Entrenadores";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_term = "";
$search_condition = "";

if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $search_term = trim($_GET['search_term']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_term) . "%";
    
    $search_condition = " WHERE nombre LIKE '$safe_search' 
                             OR apellido LIKE '$safe_search'
                             OR documento_id LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-user-tie"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_entrenador.php" class="btn-primary">
                <i class="fas fa-plus"></i> Añadir Nuevo Entrenador
            </a>
            
        </div>
        
        <?php
        if (isset($_GET['error'])) {
            $error_message = '';
            
            if ($_GET['error'] == 'fk_asignacion') {
                $error_message = 'ERROR: No se puede eliminar este entrenador. ¡Está actualmente asignado! Primero debe eliminar o reasignar las entradas en la tabla de ASIGNACIÓN.';
            } else if ($_GET['error'] == 'fk_block') {
                $error_message = 'ERROR: No se puede eliminar este entrenador. Existen registros que dependen de él. Revise las tablas relacionadas.';
            }

            if (!empty($error_message)) {
        ?>
                <div class="alert-error mt-10" style="margin-top: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                </div>
        <?php
            }
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_term" class="search-input" placeholder="Buscar por Nombre, Apellido o Documento ID..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_term)): ?>
                <a href="listar_entrenador.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT id_entrenador, documento_id, nombre, apellido, telefono
                 FROM entrenador 
                 " . $search_condition . " 
                 ORDER BY apellido ASC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Documento ID</th>";
                            echo "<th>Nombre Completo</th>";
                            echo "<th>Teléfono</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Documento ID">'. htmlspecialchars($row['documento_id']) .'</td>';
                            echo '<td data-label="Nombre">'. htmlspecialchars($row['nombre']) . ' ' . htmlspecialchars($row['apellido']) .'</td>';
                            echo '<td data-label="Teléfono">'. htmlspecialchars($row['telefono']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_entrenador.php?id=' . $row['id_entrenador'] . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                
                                echo '<a href="eliminar_entrenador.php?id=' . $row['id_entrenador'] . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'ADVERTENCIA: ¿Estás seguro de que quieres eliminar este entrenador? Si hay datos asociados, la eliminación puede fallar.\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron entrenadores ';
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