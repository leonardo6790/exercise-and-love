<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="corazon_azul.png" type="image/png">
    <title>Para Ti ❤️</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Georgia', serif;
        }

        body{
            min-height:100vh;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .book{
            max-width:800px;
            background:white;
            padding:50px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,.2);
            animation: aparecer 1.2s ease;
        }

        h1{
            text-align:center;
            color:#d6336c;
            margin-bottom:30px;
            font-size:3rem;
        }

        p{
            font-size:1.2rem;
            line-height:1.9;
            color:#444;
            margin-bottom:20px;
            text-align:justify;
        }

        .heart{
            text-align:center;
            font-size:4rem;
            margin-top:20px;
            animation: latido 1.5s infinite;
        }

        @keyframes latido{
            0%,100%{transform:scale(1);}
            50%{transform:scale(1.15);}
        }

        @keyframes aparecer{
            from{
                opacity:0;
                transform:translateY(30px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }
        button{
            display:block;
            margin-left: 10rem ;
            padding:10px 20px;
            font-size:1rem;
            color:white;
            background:#d6336c;
            border:none;
            border-radius:5px;
            cursor:pointer;
            transition:background 0.3s ease;
        }
        button:hover{
            background:#c82361;
        }
    </style>
</head>
<body>

<div class="book">
    <h1>Para Ti ❤️</h1>

    <p>
        Se que no soy el mejor escribiendo ni el mas romantico pero espero sepas que cada palabra es con mucho amor y si con animo de perdon porque te amo un monton y quiero que en verdad sepas que eres el amor de mi vida y que no quiero perderte por nada del mundo porque si no me muero.
    </p>

    <p>
        Se que a veces tenemos diferencias y cometemos errores o hablamos a veces sin pensar,
        pero nada de eso cambia lo mucho que te amo. Se que acabo de cometer un error, pero quiero que sepas que estoy dispuesto a aprender de él y a ser mejor para nosotros.
    </p>

    <p>
        Eres la persona mas importante de mi vida y no quiero que pienses que no te amo porque de todas las cosas que pasan por mi cabeza es jamas dejar de amarte porque tu eres mi todo, mi cielo, mi vida, mi compañera y la que reina en este corazoncito que solamente late por verte sonreir y no sabes lo mucho que me duele que estemos asi mi amor preciosa.
    </p>

    <p>
        Perdoname si te hice sentir mal por mi actiud, esa nunca fue mi intencion mi reinita, nada justifica lo que hice, pero
        quiero que sepas que enverdad te amo que de esto aprendere y que luchare siempre por lo nuestro mi amor.
    </p>

    <p>
        Eres la mujer que alumbra mi camino y ten en cuenta que aunque pasen estas cosas yo jamas pero jamas te dejare de amar mi amor y espero que puedas recibir esta pequeña muestra de perdon porque te mereces todo lo mas hermoso del mundo y espero siempre poder dartelo.
    </p>

    <div class="heart">❤️</div>
</div>
        <button onclick="window.location.href='segundaPagina.php'">Siguiente Página</button>
</body>
</html>