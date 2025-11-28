<?php
$ruta_base = '../'; 
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Categorías de Equipo";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_name = "";
$search_condition = "";

if (isset($_GET['search_name']) && !empty(trim($_GET['search_name']))) {
    $search_name = trim($_GET['search_name']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_name) . "%";
    
    $search_condition = " WHERE nombre_categoria LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-layer-group"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_categoria.php" class="btn-primary">
                <i class="fas fa-plus"></i> Añadir Nueva Categoría
            </a>
        </div>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_name" class="search-input" placeholder="Buscar por Nombre de Categoría..." value="<?php echo htmlspecialchars($search_name); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_name)): ?>
                <a href="listar_categoria.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT id_categoria, nombre_categoria 
                FROM categoria_equipo 
                " . $search_condition . " 
                ORDER BY nombre_categoria ASC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Nombre de la Categoría</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Nombre">'. htmlspecialchars($row['nombre_categoria']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_categoria.php?id=' . $row['id_categoria'] . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_categoria.php?id=' . $row['id_categoria'] . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'ADVERTENCIA: ¿Estás seguro de que quieres eliminar esta categoría? Si hay equipos asociados, la eliminación fallará.\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron categorías ';
                if (!empty($search_name)) {
                    echo ' con el nombre "' . htmlspecialchars($search_name) . '"';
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