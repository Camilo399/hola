<?php
require_once "../CONEXION/conexion.php";
$ruta_base = '../'; 

$titulo = "Gestión de Usuarios y Roles";
include $ruta_base . 'TEMPORALES/header.php'; 

$search_term = "";
$search_condition = "";

if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $search_term = trim($_GET['search_term']);
    
    $safe_search = "%" . mysqli_real_escape_string($link, $search_term) . "%";
    
    $search_condition = " WHERE u.documento_id LIKE '$safe_search' 
                            OR u.usuario LIKE '$safe_search'
                            OR r.nombre_rol LIKE '$safe_search'";
}

function obtenerUsuariosConRol($link, $condition = "") {
    $sql = "SELECT 
                u.id_usuario, 
                u.documento_id, 
                u.usuario, 
                u.email, 
                r.nombre_rol, 
                u.activo
            FROM usuario u
            INNER JOIN rol r ON u.id_rol = r.id_rol
            " . $condition . "
            ORDER BY u.id_usuario ASC";
    
    if($result = mysqli_query($link, $sql)){
        return $result;
    }
    return false;
}

$usuarios_result = obtenerUsuariosConRol($link, $search_condition);
?>

<div class="content">
    <main class="dashboard-main">
        <h2><i class="fas fa-users-cog"></i> <?php echo $titulo; ?></h2>
        
        <div class="crud-actions">
            </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="search-form">
            <input type="text" name="search_term" class="search-input" placeholder="Buscar por Documento, Usuario o Rol..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Buscar</button>
            
            <?php if (!empty($search_term)): ?>
                <a href="listar_usuario.php" class="btn-clear-search"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>

        <?php
        if($usuarios_result && mysqli_num_rows($usuarios_result) > 0){
            
            echo '<table class="data-table card-table">'; 
                echo "<thead>";
                    echo "<tr>";
                        echo "<th>Documento</th>";
                        echo "<th>Nombre de Usuario</th>";
                        echo "<th>Email</th>";
                        echo "<th>Rol</th>";
                        echo "<th>Estado</th>";
                        echo "<th>Acciones</th>";
                    echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                while($row = mysqli_fetch_array($usuarios_result)){
                    $estado = $row['activo'] ? '<span class="status-active"><i class="fas fa-check-circle"></i> Activo</span>' : '<span class="status-inactive"><i class="fas fa-times-circle"></i> Inactivo</span>';
                    
                    echo "<tr>";
                        // Columna ID eliminada
                        echo '<td data-label="Documento">'. htmlspecialchars($row['documento_id']) .'</td>';
                        echo '<td data-label="Usuario">'. htmlspecialchars($row['usuario']) .'</td>';
                        echo '<td data-label="Email">'. htmlspecialchars($row['email']) .'</td>';
                        echo '<td data-label="Rol">'. htmlspecialchars($row['nombre_rol']) .'</td>';
                        echo '<td data-label="Estado" style="text-align: center;">'. $estado .'</td>';
                        
                        echo '<td data-label="Acciones">';
                            echo '<a href="eliminar_usuario.php?id=' . $row['id_usuario'] . '" title="Eliminar" class="btn-action delete" onclick="return confirm(\'ADVERTENCIA: ¿Estás seguro de que quieres eliminar este usuario? Las relaciones con Jugador o Entrenador se perderán.\');"><i class="fas fa-trash-alt"></i></a>';
                        echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
            echo "</table>";
            
            mysqli_free_result($usuarios_result);
        } else{
            echo '<div class="alert-info"><i class="fas fa-info-circle"></i> No hay usuarios registrados';
            if (!empty($search_term)) {
                echo ' que coincidan con el término "' . htmlspecialchars($search_term) . '"';
            }
            echo '.</div>';
        }
        
        mysqli_close($link);
        ?>
    </main>
</div>

<?php include $ruta_base . 'TEMPORALES/footer.php'; ?>