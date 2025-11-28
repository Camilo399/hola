<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Gestión de Jugadores";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_term = "";
$search_condition = "";

if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $search_term = trim($_GET['search_term']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_term) . "%";
    
    $search_condition = " WHERE j.nombre LIKE '$safe_search' 
                             OR j.apellido LIKE '$safe_search'
                             OR j.documento_identidad LIKE '$safe_search'
                             OR c.nombre_categoria LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-running"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_jugador.php" class="btn-primary">
                <i class="fas fa-user-plus"></i> Añadir Nuevo Jugador
            </a>
            
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_term" class="search-input" placeholder="Buscar por Nombre, Apellido, Documento o Categoría..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_term)): ?>
                <a href="listar_jugador.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT j.id_jugador, j.documento_identidad, j.nombre, j.apellido, j.telefono_contacto, j.fecha_nacimiento, 
                         c.nombre_categoria, e.nombre_estado
                 FROM jugador j
                 INNER JOIN categoria_equipo c ON j.id_categoria = c.id_categoria
                 INNER JOIN estado_jugador e ON j.id_estado_jugador = e.id_estado_jugador
                 " . $search_condition . "
                 ORDER BY j.id_jugador DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table card-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Documento ID</th>"; 
                            echo "<th>Nombre Completo</th>";
                            echo "<th>Categoría</th>";
                            echo "<th>Estado</th>";
                            echo "<th>Fecha Nac.</th>";
                            echo "<th>Teléfono</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Documento ID" style="text-align: center;">'. htmlspecialchars($row['documento_identidad']) .'</td>';
                            echo '<td data-label="Nombre Completo" style="text-align: center;">'. htmlspecialchars($row['nombre']) . " " . htmlspecialchars($row['apellido']) .'</td>';
                            echo '<td data-label="Categoría" style="text-align: center;">'. htmlspecialchars($row['nombre_categoria']) .'</td>';
                            echo '<td data-label="Estado" style="text-align: center;">'. htmlspecialchars($row['nombre_estado']) .'</td>';
                            echo '<td data-label="Fecha Nac." style="text-align: center;">'. htmlspecialchars($row['fecha_nacimiento']) .'</td>';
                            echo '<td data-label="Teléfono" style="text-align: center;">'. htmlspecialchars($row['telefono_contacto']) .'</td>';
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_jugador.php?id=' . $row['id_jugador'] . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_jugador.php?id=' . $row['id_jugador'] . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar a este jugador?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron jugadores';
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