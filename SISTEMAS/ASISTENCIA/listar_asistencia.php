<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Registro de Asistencia General";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_name = "";
$search_condition = "";

if (isset($_GET['search_name']) && !empty(trim($_GET['search_name']))) {
    $search_name = trim($_GET['search_name']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_name) . "%";
    
    $search_condition = " WHERE j.nombre LIKE '$safe_search' OR j.apellido LIKE '$safe_search'";
}
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-clipboard-list"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_asistencia.php" class="btn-primary">
                <i class="fas fa-plus"></i> Registrar Asistencia (Manual)
            </a>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_name" class="search-input" placeholder="Buscar por Nombre o Apellido del Jugador..." value="<?php echo htmlspecialchars($search_name); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_name)): ?>
                <a href="listar_asistencia.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT 
                    a.id_asistencia, 
                    CONCAT(j.nombre, ' ', j.apellido) AS nombre_jugador, 
                    ta.nombre_tipo AS tipo_asistencia,
                    a.fecha_registro,
                    CASE 
                        WHEN a.id_entrenamiento IS NOT NULL THEN CONCAT('Entrenamiento ID: ', a.id_entrenamiento)
                        WHEN a.id_evento IS NOT NULL THEN CONCAT('Evento ID: ', a.id_evento)
                        ELSE 'Actividad Desconocida'
                    END AS actividad
                FROM asistencia a
                INNER JOIN jugador j ON a.id_jugador = j.id_jugador
                INNER JOIN tipo_asistencia ta ON a.id_tipo_asistencia = ta.id_tipo_asistencia
                " . $search_condition . " 
                ORDER BY a.fecha_registro DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Jugador</th>";
                            echo "<th>Tipo Asistencia</th>";
                            echo "<th>Actividad Relacionada</th>";
                            echo "<th>Fecha Registro</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Jugador">'. htmlspecialchars($row['nombre_jugador']) .'</td>';
                            echo '<td data-label="Asistencia">'. htmlspecialchars($row['tipo_asistencia']) .'</td>';
                            echo '<td data-label="Actividad">'. htmlspecialchars($row['actividad']) .'</td>';
                            echo '<td data-label="Fecha">'. date('d/m/Y H:i', strtotime($row['fecha_registro'])) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_asistencia.php?id=' . htmlspecialchars($row['id_asistencia']) . '" title="Editar" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_asistencia.php?id=' . htmlspecialchars($row['id_asistencia']) . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este registro de asistencia?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No se encontraron registros de asistencia ';
                if (!empty($search_name)) {
                    echo ' para el jugador "' . htmlspecialchars($search_name) . '"';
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