<?php
$frases_futbol = [
    "\"El balón no se mancha.\" - Diego Maradona",
    "\"En mi mente, siempre soy el mejor.\" - Cristiano Ronaldo",
    "\"El secreto es darse cuenta de que se puede aprender de los demás y que hay que seguir trabajando para mejorar.\" - Lionel Messi",
    "\"Lo más importante es creer en uno mismo. Si haces eso, cualquier cosa es posible.\" - Pelé",
    "\"Ganar no es lo más importante, es lo único.\" - Marcelo Gallardo",
    "\"Si no crees que puedes, no tienes ninguna posibilidad.\" - Arsène Wenger",
    "\"Prefiero 50 minutos malos que 5 buenos, porque los 5 malos son de trabajo.\" - Johan Cruyff",
    "\"El fútbol es un juego simple: veintisiete hombres corren detrás de un balón durante noventa minutos y al final, los alemanes ganan.\" - Gary Lineker",
    "\"Si el árbitro se equivoca a tu favor, ¡perfecto! Si se equivoca en contra, ¡es una conspiración!\" - Frase de Vestuario.",
    "\"Fácil es no fallar un penalti. Lo difícil es fallarlo.\" - Frase de Tópico.",
    "\"Tener un buen portero es tener ya medio equipo. La otra mitad es no tener defensa.\" - Sarcasmo Anónimo.",
    "\"La táctica es maravillosa, pero ¿de qué sirve si luego no hay quien le pegue bien al balón?\" - Humor de Entrenador.",
    "\"A veces me pregunto si el VAR revisa más jugadas que yo mis errores en la vida.\" - Reflexión Post-Partido.",
    "\"Dime cómo entrenas y te diré cuántos partidos perderás por lesión.\" - Frase del Médico Deportivo.",
    "\"El 90% de los goles de chilena son suerte. El otro 10% es la cámara lenta.\" - Crítica Cínica.",
    "\"Si metemos un gol en los primeros 5 minutos, probablemente nos remontarán. Es la ley del fútbol.\" - Pessimismo Realista.",
    "\"La diferencia entre un jugador caro y uno barato es que el caro tiene un mejor abogado.\" - Humor Financiero."
];
$frase_aleatoria = $frases_futbol[array_rand($frases_futbol)];

$ruta_base = isset($ruta_base) ? $ruta_base : ''; 
?>

<footer class="footer-admin">
    <div class="footer-content-wrapper">
        <p class="copy-text"><i class="fas fa-copyright"></i> Alianza Ráquira. Todos los derechos reservados.</p>
        <p class="random-quote">
            <i class="fas fa-quote-left"></i> <?php echo $frase_aleatoria; ?>
        </p>
    </div>
</footer>
<script src="<?php echo $ruta_base; ?>JS/temporales.js"></script>
</body>
</html>