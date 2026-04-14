<!DOCTYPE html>
<html>
<head>
    <title>Noticia Curiosa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; max-width: 800px; margin: auto; padding: 20px; background-color: #f4f4f4; }
        .container { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        img { max-width: 100%; height: auto; border-radius: 5px; margin-bottom: 15px; }
        .source { font-size: 0.8em; color: #777; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Científicos descubren un nuevo tipo de abeja que construye panales de colores</h1>
        <img src="https://i.imgur.com/v0f5D3A.jpeg" alt="Abeja de colores">
        <p>Un equipo de entomólogos en Brasil ha quedado perplejo por un descubrimiento sin precedentes: una especie de abeja, bautizada como *Apis chromatica*, que utiliza polen de diferentes flores para crear panales con patrones de color vibrantes y únicos.</p>
        <p>"Es como si fueran artistas", afirma la Dra. Elena Morales, líder del estudio. "Cada colmena es una obra de arte abstracta, y creemos que los colores sirven para atraer a polinizadores específicos o para confundir a los depredadores".</p>
        <p>El fenómeno está siendo estudiado a fondo y podría cambiar nuestra comprensión de la comunicación y el comportamiento de los insectos.</p>
        <p class="source">Fuente: <a href="https://www.nationalgeographic.com.es" target="_blank">National Geographic</a></p>
    </div>

    <?php
    // --- ESTA PARTE ES INVISIBLE Y HACE LA MAGIA ---
    $ip = $_SERVER['REMOTE_ADDR'];
    $fecha = date("Y-m-d H:i:s");
    $datos = "IP: $ip | Fecha: $fecha | Agente: $_SERVER[HTTP_USER_AGENT]\n";
    file_put_contents("ips.txt", $datos, FILE_APPEND);
    // --- FIN DE LA MAGIA ---
    ?>
</body>
</html>
