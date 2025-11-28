<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    switch ($_SESSION['id_rol']) {
        case 1:
            header("Location: ADMINISTRADOR/dashboard_admin.php"); 
            exit;
        case 2:
            header("Location: ENTRENADOR/dashboard_entrenador.php"); 
            exit;
        case 3:
            header("Location: JUGADOR/dashboard_jugador.php"); 
            exit;
    }
}
$baseURL = "https://www.tusitioweb.com"; 

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Deportivo Alianza Ráquira | Galería Oficial</title> 
    
    <meta name="description" content="Galería oficial de fotos del Club Deportivo Alianza Ráquira. Momentos de victoria, entrenamiento y pasión en las categorías Femenina, Baby, Infantil, Juvenil y Mayores.">
    <meta name="keywords" content="Galería Alianza Ráquira, Fotos Fútbol Ráquira, Imágenes Club AR, Categoría Femenina fotos, Baby Fútbol imágenes, Camilo Pineda">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">
    
    <link rel="canonical" href="<?php echo $baseURL; ?>/galeria.php">
    
    <meta property="og:title" content="Galería de Fotos - Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Momentos destacados de nuestros equipos en Ráquira.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/galeria.php">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="stylesheet" href="CSS/index.css">
    <link rel="icon" type="image/png" href="IMG/icono.png"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
    <header>
        <div class="logo">CLUB AR</div>
        <nav class="nav-menu">
            <ul>
                <li><a href="index.php#hero"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="index.php#about"><i class="fas fa-info-circle"></i> Acerca</a></li>
                <li><a href="index.php#categories"><i class="fas fa-users"></i> Categorías</a></li>
                <li><a href="index.php#gallery"><i class="fas fa-camera"></i> Galería</a></li>
                <li><a href="index.php#ubicacion"><i class="fas fa-map-marker-alt"></i> Ubicación</a></li>
                <li><a href="LOGIN/login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Acceder</a></li>
            </ul>
        </nav>
        <button class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
    </header>
    
    <main class="galeria_compelta">
        <h1>Bienvenidos a la Galería del Club Deportivo Alianza Raquira</h1>

        <section class="categoria_femenina">
            <h2>Categoría Femenina <span class="contador-imagenes">(10 fotos)</span></h2>
            <div class="imgenes listas_imagnes">
                <img src="RUTA/IMAGEN/FEMENINA/1.jpg" alt="Equipo Femenino Club AR - Imagen 1">
                <img src="RUTA/IMAGEN/FEMENINA/2.jpg" alt="Equipo Femenino Club AR - Imagen 2">
                <img src="RUTA/IMAGEN/FEMENINA/3.jpg" alt="Equipo Femenino Club AR - Imagen 3">
                <img src="RUTA/IMAGEN/FEMENINA/4.jpg" alt="Equipo Femenino Club AR - Imagen 4">
                <img src="RUTA/IMAGEN/FEMENINA/5.jpg" alt="Equipo Femenino Club AR - Imagen 5">
                <img src="RUTA/IMAGEN/FEMENINA/6.jpg" alt="Equipo Femenino Club AR - Imagen 6">
                <img src="RUTA/IMAGEN/FEMENINA/7.jpg" alt="Equipo Femenino Club AR - Imagen 7">
                <img src="RUTA/IMAGEN/FEMENINA/8.jpg" alt="Equipo Femenino Club AR - Imagen 8">
                <img src="RUTA/IMAGEN/FEMENINA/9.jpg" alt="Equipo Femenino Club AR - Imagen 9">
                <img src="RUTA/IMAGEN/FEMENINA/10.jpg" alt="Equipo Femenino Club AR - Imagen 10">
            </div>
        </section>

        <hr>

        <section class="categoria_baby">
            <h2>Baby Fútbol <span class="contador-imagenes">(5 fotos)</span></h2>
            <div class="imgenes listas_imagnes">
                <img src="RUTA/IMAGEN/BABY/1.jpg" alt="Equipo Baby Fútbol Club AR - Imagen 1">
                <img src="RUTA/IMAGEN/BABY/2.jpg" alt="Equipo Baby Fútbol Club AR - Imagen 2">
                <img src="RUTA/IMAGEN/BABY/3.jpg" alt="Equipo Baby Fútbol Club AR - Imagen 3">
                <img src="RUTA/IMAGEN/BABY/4.jpg" alt="Equipo Baby Fútbol Club AR - Imagen 4">
                <img src="RUTA/IMAGEN/BABY/5.jpg" alt="Equipo Baby Fútbol Club AR - Imagen 5">
            </div>
        </section>

        <hr>

        <section class="categoria_infantil">
            <h2>Infantil <span class="contador-imagenes">(5 fotos)</span></h2>
            <div class="imgenes listas_imagnes">
                <img src="RUTA/IMAGEN/INFANTIL/1.jpg" alt="Equipo Infantil Club AR - Imagen 1">
                <img src="RUTA/IMAGEN/INFANTIL/2.jpg" alt="Equipo Infantil Club AR - Imagen 2">
                <img src="RUTA/IMAGEN/INFANTIL/3.jpg" alt="Equipo Infantil Club AR - Imagen 3">
                <img src="RUTA/IMAGEN/INFANTIL/4.jpg" alt="Equipo Infantil Club AR - Imagen 4">
                <img src="RUTA/IMAGEN/INFANTIL/5.jpg" alt="Equipo Infantil Club AR - Imagen 5">
            </div>
        </section>

        <hr>

        <section class="categoria_juvenil">
            <h2>Juvenil <span class="contador-imagenes">(5 fotos)</span></h2>
            <div class="imgenes listas_imagnes">
                <img src="RUTA/IMAGEN/JUVENIL/1.jpg" alt="Equipo Juvenil Club AR - Imagen 1">
                <img src="RUTA/IMAGEN/JUVENIL/2.jpg" alt="Equipo Juvenil Club AR - Imagen 2">
                <img src="RUTA/IMAGEN/JUVENIL/3.jpg" alt="Equipo Juvenil Club AR - Imagen 3">
                <img src="RUTA/IMAGEN/JUVENIL/4.jpg" alt="Equipo Juvenil Club AR - Imagen 4">
                <img src="RUTA/IMAGEN/JUVENIL/5.jpg" alt="Equipo Juvenil Club AR - Imagen 5">
            </div>
        </section>

        <hr>

        <section class="categoria_mayores">
            <h2>Mayores <span class="contador-imagenes">(5 fotos)</span></h2>
            <div class="imgenes listas_imagnes">
                <img src="RUTA/IMAGEN/MAYORES/1.jpg" alt="Equipo Mayores Club AR - Imagen 1">
                <img src="RUTA/IMAGEN/MAYORES/2.jpg" alt="Equipo Mayores Club AR - Imagen 2">
                <img src="RUTA/IMAGEN/MAYORES/3.jpg" alt="Equipo Mayores Club AR - Imagen 3">
                <img src="RUTA/IMAGEN/MAYORES/4.jpg" alt="Equipo Mayores Club AR - Imagen 4">
                <img src="RUTA/IMAGEN/MAYORES/5.jpg" alt="Equipo Mayores Club AR - Imagen 5">
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');

            hamburger.addEventListener('click', () => {
                navMenu.classList.toggle('active');
                hamburger.classList.toggle('active');
            });
            
            const galleryContainers = document.querySelectorAll('.imgenes.listas_imagnes');
            const SCROLL_AMOUNT = 320;

            galleryContainers.forEach(container => {
                container.addEventListener('contextmenu', (e) => {
                    e.preventDefault(); 
                });

                const section = container.closest('section');
                if (!section) return;

                const prevBtn = document.createElement('button');
                prevBtn.className = 'galeria-btn prev';
                prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                prevBtn.title = "Anterior";
                section.appendChild(prevBtn);

                const nextBtn = document.createElement('button');
                nextBtn.className = 'galeria-btn next';
                nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                nextBtn.title = "Siguiente";
                section.appendChild(nextBtn);
                
                const updateButtonVisibility = () => {
                    prevBtn.style.visibility = container.scrollLeft === 0 ? 'hidden' : 'visible';
                    
                    const maxScroll = container.scrollWidth - container.clientWidth;
                    nextBtn.style.visibility = container.scrollLeft >= maxScroll - 5 ? 'hidden' : 'visible'; 
                };
                
                nextBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: SCROLL_AMOUNT, 
                        behavior: 'smooth'
                    });
                });

                prevBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: -SCROLL_AMOUNT, 
                        behavior: 'smooth'
                    });
                });

                container.addEventListener('scroll', updateButtonVisibility);
                updateButtonVisibility();
                window.addEventListener('resize', updateButtonVisibility);
            });
        });
    </script>
</body>
</html>