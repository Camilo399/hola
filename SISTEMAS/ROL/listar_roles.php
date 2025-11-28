<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Roles del Sistema";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_term = "";
$search_condition = "";

if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $search_term = trim($_GET['search_term']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_term) . "%";
    
    $search_condition = " WHERE nombre_rol LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-id-badge"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_rol.php" class="btn-primary">
                <i class="fas fa-plus"></i> Crear Nuevo Rol
            </a>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_term" class="search-input" placeholder="Buscar por Nombre del Rol..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_term)): ?>
                <a href="listar_roles.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT id_rol, nombre_rol 
                FROM rol 
                " . $search_condition . "
                ORDER BY id_rol ASC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>ID</th>";
                            echo "<th>Nombre del Rol</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="ID" style="text-align: center;">'. $row['id_rol'] .'</td>';
                            echo '<td data-label="Nombre">'. htmlspecialchars($row['nombre_rol']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_rol.php?id=' . $row['id_rol'] . '" title="Editar Rol" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_rol.php?id=' . $row['id_rol'] . '" title="Eliminar Rol" class="btn-action delete" onclick="return confirm(\'ADVERTENCIA: ¿Estás seguro de que quieres eliminar este Rol? Esto afectará a los usuarios vinculados.\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No hay roles registrados';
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