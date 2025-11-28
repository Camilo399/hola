<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Entrenamientos";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_category = "";
$search_condition = "";

if (isset($_GET['search_category']) && !empty(trim($_GET['search_category']))) {
    $search_category = trim($_GET['search_category']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_category) . "%";
    
    $search_condition = " AND c.nombre_categoria LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-calendar-alt"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_entrenamiento.php" class="btn-primary">
                <i class="fas fa-plus"></i> Programar Nuevo Entrenamiento
            </a>
        </div>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_category" class="search-input" placeholder="Buscar por Nombre de Categoría..." value="<?php echo htmlspecialchars($search_category); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_category)): ?>
                <a href="listar_entrenamiento.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT e.id_entrenamiento, e.fecha, e.hora_inicio, e.hora_fin, e.lugar, 
                        c.nombre_categoria, e.descripcion
                FROM entrenamiento e
                INNER JOIN categoria_equipo c ON e.id_categoria = c.id_categoria
                WHERE 1=1 " . $search_condition . " 
                ORDER BY e.fecha DESC, e.hora_inicio DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Fecha</th>";
                            echo "<th>Hora</th>";
                            echo "<th>Categoría</th>";
                            echo "<th>Lugar</th>";
                            echo "<th>Descripción</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        $hora = date("H:i", strtotime($row['hora_inicio'])) . " - " . date("H:i", strtotime($row['hora_fin']));
                        echo "<tr>";
                            echo '<td data-label="Fecha" style="text-align: center;">'. htmlspecialchars($row['fecha']) .'</td>';
                            echo '<td data-label="Hora" style="text-align: center;">'. $hora .'</td>';
                            echo '<td data-label="Categoría" style="text-align: center;">'. htmlspecialchars($row['nombre_categoria']) .'</td>';
                            echo '<td data-label="Lugar" style="text-align: center;">'. htmlspecialchars($row['lugar']) .'</td>';
                            echo '<td data-label="Descripción">'. nl2br(htmlspecialchars($row['descripcion'])) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_entrenamiento.php?id=' . htmlspecialchars($row['id_entrenamiento']) . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_entrenamiento.php?id=' . htmlspecialchars($row['id_entrenamiento']) . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este entrenamiento?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron entrenamientos programados';
                if (!empty($search_category)) {
                    echo ' para la categoría "' . htmlspecialchars($search_category) . '"';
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