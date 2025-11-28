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
    <title>Club Deportivo Alianza Ráquira | Fútbol Femenino, Baby, Infantil y Juvenil</title>
    
    <meta name="description" content="Sitio oficial del Club Deportivo Alianza Ráquira. Formando talentos en categorías Femenina, Baby, Infantil, Juvenil y Mayores. ¡Pasión por el fútbol en Ráquira!">
    <meta name="keywords" content="Club Deportivo Alianza Ráquira, Fútbol Ráquira, Club AR, Categoría Femenina, Baby Fútbol, Infantil Ráquira, Juvenil, Inscripciones Fútbol, Camilo Pineda">
    <meta name="author" content="Camilo Pineda">
    <meta name="copyright" content="Club Deportivo Alianza Ráquira 2025">

    <link rel="canonical" href="<?php echo $baseURL; ?>/index.php">

    <meta property="og:title" content="Club Deportivo Alianza Ráquira">
    <meta property="og:description" content="Sitio oficial del Club Deportivo Alianza Ráquira. Formando talentos en Boyacá.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $baseURL; ?>/index.php">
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
    <section id="hero" class="hero-section">
        <div class="hero-content animate-fade-in-up">
            <h1>Pasión, Disciplina y Goles.</h1>
            <p>El hogar del fútbol en Ráquira.</p>
            <a href="LOGIN/registro_login.php" class="btn-primary">¡Únete al Equipo!</a>
        </div>
    </section>
    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title animate-fade-in-up">Nuestro Club</h2>
            <div class="coach-card animate-slide-in-left">
                <div class="coach-photo">
                    <img src="IMG/perfil.jpg" alt="Foto del Entrenador Principal">
                </div>
                <div class="coach-info">
                    <strong>Profesor Ejemplo</strong>
                    <span>Entrenador Principal</span>
                    <p>Con más de 15 años de experiencia, el Profesor Ejemplo lidera nuestra academia. Su enfoque se centra en el desarrollo integral del jugador, combinando técnica, táctica y valores.</p>
                </div>
            </div>
            <div class="club-info animate-fade-in-up">
                <p>Alianza Ráquira es más que un club; es una familia. Nuestro objetivo es formar atletas de alto rendimiento y ciudadanos ejemplares. Creemos firmemente que el deporte es la mejor herramienta para el desarrollo social y personal en la región.</p>
                <figure class="animate-zoom-in">
                    <img src="IMG/TRES.jpg" alt="Foto del equipo entrenando">
                    <figcaption>Entrenamiento en nuestras instalaciones.</figcaption>
                </figure>
                <p>Contamos con modernas instalaciones y un cuerpo técnico certificado para garantizar la mejor formación deportiva para todas las edades.</p>
            </div>
        </div>
    </section>
    <section id="categories" class="categories-section">
        <div class="container">
            <h2 class="section-title animate-fade-in-up">Nuestras Categorías</h2>
            <p class="section-description animate-fade-in-up">Ofrecemos formación especializada para todas las edades, desde iniciación hasta rendimiento profesional.</p>
            <div class="categories-grid">
                <div class="category-item animate-slide-in-left delay-100">
                    <i class="fas fa-child"></i>
                    <h3>Baby Fútbol</h3>
                    <p>5 a 8 años. Fundamentos básicos y motricidad.</p>
                </div>
                <div class="category-item animate-fade-in-up delay-200">
                    <i class="fas fa-running"></i>
                    <h3>Infantil</h3>
                    <p>9 a 12 años. Desarrollo técnico y táctico básico.</p>
                </div>
                <div class="category-item animate-fade-in-up delay-300">
                    <i class="fas fa-shield-alt"></i>
                    <h3> Pre Juvenil</h3>
                    <p>13 a 14años. Preparación física y rendimiento competitivo.</p>
                </div>
                <div class="category-item animate-slide-in-right delay-400">
                    <i class="fas fa-futbol"></i>
                    <h3>Juvenil</h3>
                    <p>15 a 17 años. Entrenamiento semi-profesional y ligas mayores.</p>
                </div>
            </div>
        </div>
    </section>
    <section id="gallery" class="gallery-section">
        <div class="container">
            <h2 class="section-title animate-fade-in-up">Nuestra Galería</h2>
            <figure class="gallery-preview animate-zoom-in">
                <img src="IMG/DOS.jpg" alt="Momentos de victoria y esfuerzo en la cancha">
                <figcaption>Momentos de victoria y esfuerzo en la cancha.</figcaption>
            </figure>
            <div class="gallery-link-container animate-fade-in-up">
                <a href="galeria.php" class="btn-primary">Ver Galería Completa</a>
            </div>
        </div>
    </section>
    <section id="ubicacion" class="location-section">
        <div class="container">
            <h2 class="section-title animate-fade-in-up"><i class="fas fa-map-marker-alt"></i> Nuestra Ubicación</h2>
            <p class="section-description animate-fade-in-up">Nos encontramos en la Cancha Municipal de Ráquira. ¡Ven a entrenar con nosotros!</p>
            
            <div class="map-container animate-fade-in-up delay-100">
                <iframe 
                    src="https://maps.google.com/maps?q=Cancha%20Municipal%20R%C3%A1quira&t=&z=14&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </section>
    <footer class="footer-section">
        <div class="container">
            <div class="footer-grid">
                
                <div class="footer-contact-info">
                    <h3><i class="fas fa-map-marker-alt"></i> Contáctanos</h3>
                    <ul class="contact-info-list animate-slide-in-left">
                        <li><i class="fas fa-map-pin"></i> Dirección: Cancha Municipal, Ráquira, Boyacá.</li>
                        <li><i class="fas fa-phone"></i> Teléfono: (310) 555-1234</li>
                        <li><i class="fas fa-envelope"></i> Email: contacto@alianzaraquira.com</li>
                    </ul>
                </div>
                
                <div class="footer-contact-form">
                    <h3><i class="fas fa-envelope-open-text"></i> Envíanos un Mensaje</h3>
                    <form action="#" method="POST" class="animate-fade-in-up">
                        <div class="form-group">
                            <input type="text" name="nombre" placeholder="Tu Nombre" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Tu Email" required>
                        </div>
                        <div class="form-group">
                            <textarea name="mensaje" rows="3" placeholder="Tu Mensaje" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Enviar</button>
                    </form>
                </div>
                
                <div class="footer-social-links">
                    <h3><i class="fas fa-share-alt"></i> Síguenos</h3>
                    <ul class="social-links-list animate-slide-in-right">
                        <li><a href="#"><i class="fab fa-facebook-f"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> X (Twitter)</a></li>
                    </ul>
                </div>

                <div class="footer-copyright">
                    © <?php echo date('Y'); ?> Club Deportivo Alianza Ráquira. Todos los derechos reservados.
                </div>
            </div> 
        </div>
    </footer>
    <script src="JS/index.js"></script>
</body>
</html>