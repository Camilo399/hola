<?php
$ruta_base = '../';
require_once $ruta_base . "CONEXION/conexion.php";

$titulo = "Gestión de Cobros y Pagos";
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
        <h2><i class="fas fa-receipt"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            <a href="crear_cobro.php" class="btn-primary">
                <i class="fas fa-plus"></i> Registrar Pago
            </a>
        </div>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_name" class="search-input" placeholder="Buscar por Nombre o Apellido del Jugador..." value="<?php echo htmlspecialchars($search_name); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_name)): ?>
                <a href="listar_cobro.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        $sql = "SELECT 
                    p.id_pago, 
                    CONCAT(j.nombre, ' ', j.apellido) AS nombre_jugador, 
                    tp.nombre_pago, 
                    p.monto, 
                    p.fecha_pago,
                    p.periodo_cubierto
                FROM pago p
                INNER JOIN jugador j ON p.id_jugador = j.id_jugador
                INNER JOIN tipo_pago tp ON p.id_tipo_pago = tp.id_tipo_pago
                " . $search_condition . " 
                ORDER BY p.fecha_pago DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                
                echo '<table class="data-table">'; 
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Jugador</th>";
                            echo "<th>Tipo de Pago</th>";
                            echo "<th>Monto</th>";
                            echo "<th>Fecha de Pago</th>";
                            echo "<th>Periodo Cubierto</th>";
                            echo "<th>Acciones</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo '<td data-label="Jugador">'. htmlspecialchars($row['nombre_jugador']) .'</td>';
                            echo '<td data-label="Tipo Pago">'. htmlspecialchars($row['nombre_pago']) .'</td>';
                            echo '<td data-label="Monto" style="text-align: right;">$'. number_format($row['monto'], 2) .'</td>'; 
                            echo '<td data-label="Fecha Pago">'. date('d/m/Y', strtotime($row['fecha_pago'])) .'</td>';
                            echo '<td data-label="Periodo">'. htmlspecialchars($row['periodo_cubierto']) .'</td>';
                            
                            echo '<td data-label="Acciones">';
                                echo '<a href="editar_cobro.php?id=' . htmlspecialchars($row['id_pago']) . '" title="Editar Pago" class="btn-action edit"><i class="fas fa-edit"></i></a>';
                                echo '<a href="eliminar_cobro.php?id=' . htmlspecialchars($row['id_pago']) . '" title="Eliminar Pago" class="btn-action delete" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este registro de pago?\');"><i class="fas fa-trash-alt"></i></a>';
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                
                mysqli_free_result($result);
            } else{
                echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No hay pagos registrados ';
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

<?php 
include $ruta_base . 'TEMPORALES/footer.php'; 
?>