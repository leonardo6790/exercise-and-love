<?php
// 📸 AQUÍ AGREGA LAS URLs DE TUS FOTOS:
// Puedes poner enlaces de internet o rutas locales (ej. 'imagenes/foto1.jpg')
$fotos = [
    "fotos amor/WhatsApp Image 2026-02-12 at 11.19.25 PM.jpeg",
    "fotos amor/WhatsApp Image 2026-02-13 at 2.46.08 AM.jpeg",
    "fotos amor/WhatsApp Image 2026-02-13 at 6.26.58 PM.jpeg",
    "fotos amor/WhatsApp Image 2026-02-13 at 6.38.33 PM.jpeg",
    "fotos amor/WhatsApp Image 2026-02-13 at 6.34.57 PM.jpeg",
    "fotos amor/WhatsApp Image 2026-02-12 at 11.19.26 PM (1).jpeg",
];

$titulo_album = "Nuestro Álbum de Recuerdos ✨";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_album; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;1,600&display=swap" rel="stylesheet">
    <link rel="icon" href="corazon_azul.png" type="image/png">
    
    <style>
        body {
            margin: 0;
            padding: 40px 20px;
            background: #fffafc;
            font-family: 'Playfair Display', serif;
            color: #4a3b42;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            font-size: 2.5rem;
            color: #bd3a72;
            margin-bottom: 10px;
            text-align: center;
        }

        .subtitle {
            font-style: italic;
            color: #8c7681;
            margin-bottom: 40px;
            text-align: center;
        }

        /* Contenedor Grid: Se adapta solo según el tamaño de la pantalla */
        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            width: 100%;
            max-width: 1100px;
            padding: 10px;
        }

        /* Tarjeta de cada foto (Efecto Polaroid/Moderno) */
        .foto-item {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(212, 92, 146, 0.1);
            border: 1px solid rgba(212, 92, 146, 0.05);
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
            aspect-ratio: 4 / 5; /* Hace que todas las tarjetas tengan la misma proporción */
        }

        .foto-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(212, 92, 146, 0.2);
        }

        /* Estilo de la imagen dentro de la tarjeta */
        .foto-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Recorta la imagen armoniosamente para que llene el espacio */
            transition: transform 0.5s ease;
        }

        /* Sutil zoom en la imagen al pasar el cursor */
        .foto-item:hover img {
            transform: scale(1.05);
        }

        /* Animación de entrada al cargar la página */
        @keyframes entrada {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .foto-item {
            animation: entrada 0.8s ease forwards;
        }
    </style>
</head>
<body>

    <h1><?php echo htmlspecialchars($titulo_album); ?></h1>
    <p class="subtitle">Cada detalle cuenta una historia</p>

    <div class="galeria-grid">
        
        <?php 
        // El ciclo foreach recorre el array de URLs y crea una tarjeta por cada una
        foreach ($fotos as $url_foto): 
        ?>
            <div class="foto-item">
                <img src="<?php echo htmlspecialchars($url_foto); ?>" alt="Momento especial" loading="lazy">
            </div>
        <?php endforeach; ?>

    </div>

</body>
</html>