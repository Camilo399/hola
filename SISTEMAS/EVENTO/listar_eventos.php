<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Eventos y Partidos";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_name = "";
$search_condition = "";

if (isset($_GET['search_name']) && !empty(trim($_GET['search_name']))) {
    $search_name = trim($_GET['search_name']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_name) . "%";
    
    $search_condition = " WHERE e.nombre_evento LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-calendar-alt"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_evento.php" class="btn-primary">
                <i class="fas fa-plus"></i> Crear Nuevo Evento
            </a>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_name" class="search-input" placeholder="Buscar por Nombre del Evento..." value="<?php echo htmlspecialchars($search_name); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_name)): ?>
                <a href="listar_eventos.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT 
                    e.id_evento, 
                    e.nombre_evento, 
                    e.fecha_hora, 
                    e.lugar, 
                    c.nombre_categoria
                FROM evento e
                INNER JOIN categoria_equipo c ON e.id_categoria = c.id_categoria
                " . $search_condition . " 
                ORDER BY e.fecha_hora DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Nombre del Evento</th>";
                            echo "<th>Fecha y Hora</th>";
                            echo "<th>Lugar</th>";
                            echo "<th>Categoría Aplicable</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Nombre">'. htmlspecialchars($row['nombre_evento']) .'</td>';
                            echo '<td data-label="Fecha/Hora">'. date('d/m/Y H:i', strtotime($row['fecha_hora'])) .'</td>';
                            echo '<td data-label="Lugar">'. htmlspecialchars($row['lugar']) .'</td>';
                            echo '<td data-label="Categoría">'. htmlspecialchars($row['nombre_categoria']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_evento.php?id=' . htmlspecialchars($row['id_evento']) . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_evento.php?id=' . htmlspecialchars($row['id_evento']) . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este evento?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron eventos registrados ';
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