<?php
$mensaje = "Estas flores son para ti â¤ï¸";
$titulo_pestana = "Flores para Ti ðŸŒ·";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>te amo</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="corazon_azul.png" type="image/png">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(ellipse at 30% 20%, #ffe4f0 0%, #ffd6eb 40%, #f9c0e0 70%, #f3a8d4 100%);
            overflow: hidden;
            font-family: 'Playfair Display', serif;
        }

        /* ===== PARTÃCULAS FLOTANTES ===== */
        .particulas {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .particula {
            position: absolute;
            opacity: 0;
            animation: subirParticula linear infinite;
        }
        .particula:nth-child(1)  { left: 5%;  animation-duration: 8s;  animation-delay: 0s;   font-size: 0.9rem; }
        .particula:nth-child(2)  { left: 15%; animation-duration: 11s; animation-delay: 1.5s; font-size: 1.1rem; }
        .particula:nth-child(3)  { left: 25%; animation-duration: 9s;  animation-delay: 3s;   font-size: 1.4rem; }
        .particula:nth-child(4)  { left: 38%; animation-duration: 13s; animation-delay: 0.8s; font-size: 0.7rem; }
        .particula:nth-child(5)  { left: 50%; animation-duration: 10s; animation-delay: 2.2s; font-size: 1rem;  }
        .particula:nth-child(6)  { left: 62%; animation-duration: 7s;  animation-delay: 4s;   font-size: 1.3rem; }
        .particula:nth-child(7)  { left: 73%; animation-duration: 12s; animation-delay: 1s;   font-size: 0.9rem; }
        .particula:nth-child(8)  { left: 83%; animation-duration: 9s;  animation-delay: 3.5s; font-size: 1.1rem; }
        .particula:nth-child(9)  { left: 92%; animation-duration: 11s; animation-delay: 0.3s; font-size: 1.5rem; }
        .particula:nth-child(10) { left: 44%; animation-duration: 8s;  animation-delay: 5s;   font-size: 0.8rem; }

        @keyframes subirParticula {
            0%   { bottom: -5%; opacity: 0;   transform: translateX(0) rotate(0deg); }
            10%  { opacity: 0.65; }
            80%  { opacity: 0.3; }
            100% { bottom: 105%; opacity: 0;  transform: translateX(28px) rotate(22deg); }
        }

        /* ===== TARJETA ===== */
        .card {
            position: relative;
            width: 480px;
            height: 700px;
            background: linear-gradient(160deg, #fff8fb 0%, #fff0f5 60%, #fde8f2 100%);
            border-radius: 32px;
            box-shadow:
                0 30px 80px rgba(180,50,110,0.22),
                0 8px 24px rgba(180,50,110,0.12),
                inset 0 1px 0 rgba(255,255,255,0.9);
            overflow: hidden;
            display: flex;
            justify-content: center;
            z-index: 1;
            animation: entradaTarjeta 1s cubic-bezier(0.22,1,0.36,1) both;
        }
        @keyframes entradaTarjeta {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0)    scale(1); }
        }
        .card::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 220px; height: 220px;
            background: radial-gradient(circle, rgba(255,200,230,0.5) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .card::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 160px; height: 160px;
            background: radial-gradient(circle, rgba(255,180,220,0.4) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .container { position: relative; width: 100%; height: 100%; }

        /* ===== MENSAJE ===== */
        .message {
            position: absolute;
            top: 42px;
            width: 100%;
            text-align: center;
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: #c0305a;
            text-shadow: 0 2px 12px rgba(192,48,90,0.25);
            animation: flotarTexto 4s ease-in-out infinite alternate;
            z-index: 10;
            letter-spacing: 0.02em;
        }
        @keyframes flotarTexto {
            0%   { transform: translateY(0px);   opacity: 1; }
            50%  { transform: translateY(-7px);  opacity: 0.9; }
            100% { transform: translateY(-12px); opacity: 1; }
        }

        /* ===== RAMO ===== */
        .ramo {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 340px;
            height: 660px;
        }

        /* ===== FLOR individual ===== */
        .flor {
            position: absolute;
            bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- Tallo --- */
        .tallo {
            width: 10px;
            height: 0;
            border-radius: 5px;
            position: relative;
            animation: crecerTalloBase 2s cubic-bezier(0.4,0,0.2,1) forwards;
        }

        /* --- Hojas --- */
        .hoja {
            position: absolute;
            opacity: 0;
            animation: brotarHoja 0.9s ease forwards;
        }

        /* --- Cabeza de la flor --- */
        .flor-cabeza {
            position: relative;
            flex-shrink: 0;
            transform: scale(0) rotate(-30deg);
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) forwards;
        }

        /* --- PÃ©talos --- */
        .petalo {
            position: absolute;
            border-radius: 50% 50% 45% 45%;
            transform-origin: bottom center;
        }
        .petalo.exterior {
            box-shadow:
                inset 0 5px 14px rgba(255,255,255,0.65),
                inset 0 -8px 16px rgba(0,0,0,0.12),
                0 6px 18px rgba(0,0,0,0.1);
        }
        .petalo.interior {
            box-shadow:
                inset 0 5px 10px rgba(255,255,255,0.75),
                0 3px 10px rgba(0,0,0,0.12);
            z-index: 2;
        }

        /* --- Centro --- */
        .centro {
            position: absolute;
            border-radius: 50%;
            z-index: 5;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        /* ================================================================
           FLOR 1 â€” Rosa principal, centro, grande
        ================================================================ */
        .flor-1 { left: 50%; transform: translateX(-50%); }

        .flor-1 .tallo {
            background: linear-gradient(to right, #4a7c23, #76b83c, #4a7c23);
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
            animation-name: crecerF1;
        }
        @keyframes crecerF1 { from{height:0} to{height:370px} }

        .flor-1 .hoja.iz {
            width:62px; height:36px; left:-55px; bottom:120px;
            background: linear-gradient(135deg,#6db33a,#2d6a18);
            border-radius:100% 0 100% 0; transform-origin:right bottom;
            animation-delay:1.2s;
        }
        .flor-1 .hoja.de {
            width:68px; height:38px; right:-58px; bottom:220px;
            background: linear-gradient(135deg,#78c040,#2d6a18);
            border-radius:0 100% 0 100%; transform-origin:left bottom;
            animation-delay:1.7s;
        }
        .flor-1 .flor-cabeza { width:190px; height:190px; animation-delay:2.5s; }
        .flor-1 .petalo.exterior {
            width:82px; height:116px; bottom:40px; left:54px;
            background: radial-gradient(ellipse at 50% 30%, #ffcce5 0%, #ff5aaa 55%, #be2070 100%);
        }
        .flor-1 .ext-1{transform:rotate(0deg)}   .flor-1 .ext-2{transform:rotate(72deg)}
        .flor-1 .ext-3{transform:rotate(144deg)} .flor-1 .ext-4{transform:rotate(216deg)}
        .flor-1 .ext-5{transform:rotate(288deg)}
        .flor-1 .petalo.interior {
            width:64px; height:92px; bottom:52px; left:63px;
            background: radial-gradient(ellipse at 50% 35%, #ffe0f0 0%, #ff3d96 65%, #961a54 100%);
        }
        .flor-1 .int-1{transform:rotate(36deg)}  .flor-1 .int-2{transform:rotate(108deg)}
        .flor-1 .int-3{transform:rotate(180deg)} .flor-1 .int-4{transform:rotate(252deg)}
        .flor-1 .int-5{transform:rotate(324deg)}
        .flor-1 .centro {
            width:40px; height:40px;
            background: radial-gradient(circle,#fff9c4 0%,#ffe066 35%,#fbc02d 70%,#f57f17 100%);
            box-shadow: 0 0 22px rgba(253,216,53,0.9), inset 0 2px 5px rgba(255,255,255,0.7);
        }
        .flor-1 .flor-cabeza {
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) 2.5s forwards,
                       respirar 4s ease-in-out 4s infinite alternate;
        }
        @keyframes respirar {
            from { transform:scale(1) rotate(0deg);  }
            to   { transform:scale(1.06) rotate(3deg); }
        }

        /* ================================================================
           FLOR 2 â€” Lila, izquierda
        ================================================================ */
        .flor-2 { left: 18%; }

        .flor-2 .tallo {
            background: linear-gradient(to right,#4a7c23,#6aab30,#4a7c23);
            animation-name: crecerF2; animation-delay:0.3s;
        }
        @keyframes crecerF2 { from{height:0} to{height:310px} }

        .flor-2 .hoja.iz {
            width:50px; height:28px; left:-44px; bottom:100px;
            background: linear-gradient(135deg,#6db33a,#2d6a18);
            border-radius:100% 0 100% 0; transform-origin:right bottom;
            animation-delay:1.4s;
        }
        .flor-2 .flor-cabeza { width:150px; height:150px; animation-delay:2.8s; }
        .flor-2 .petalo.exterior {
            width:62px; height:90px; bottom:32px; left:44px;
            background: radial-gradient(ellipse at 50% 30%,#e8d0ff 0%,#c066ee 55%,#7b1fa2 100%);
        }
        .flor-2 .ext-1{transform:rotate(0deg)}   .flor-2 .ext-2{transform:rotate(72deg)}
        .flor-2 .ext-3{transform:rotate(144deg)} .flor-2 .ext-4{transform:rotate(216deg)}
        .flor-2 .ext-5{transform:rotate(288deg)}
        .flor-2 .petalo.interior {
            width:50px; height:72px; bottom:41px; left:50px;
            background: radial-gradient(ellipse at 50% 35%,#f3e4ff 0%,#b044e0 65%,#6a1b9a 100%);
        }
        .flor-2 .int-1{transform:rotate(36deg)}  .flor-2 .int-2{transform:rotate(108deg)}
        .flor-2 .int-3{transform:rotate(180deg)} .flor-2 .int-4{transform:rotate(252deg)}
        .flor-2 .int-5{transform:rotate(324deg)}
        .flor-2 .centro {
            width:30px; height:30px;
            background: radial-gradient(circle,#fff 0%,#fff9c4 35%,#fdd835 70%,#f9a825 100%);
            box-shadow: 0 0 16px rgba(253,216,53,0.8), inset 0 1px 4px rgba(255,255,255,0.8);
        }
        .flor-2 .flor-cabeza {
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) 2.8s forwards,
                       mecer 5s ease-in-out 4.2s infinite alternate;
        }
        @keyframes mecer {
            from { transform:scale(1) rotate(-4deg); }
            to   { transform:scale(1.04) rotate(4deg); }
        }

        /* ================================================================
           FLOR 3 â€” Naranja/coral, derecha
        ================================================================ */
        .flor-3 { right: 18%; }

        .flor-3 .tallo {
            background: linear-gradient(to right,#4a7c23,#6aab30,#4a7c23);
            animation-name: crecerF3; animation-delay:0.5s;
        }
        @keyframes crecerF3 { from{height:0} to{height:290px} }

        .flor-3 .hoja.de {
            width:52px; height:30px; right:-46px; bottom:90px;
            background: linear-gradient(135deg,#78c040,#2d6a18);
            border-radius:0 100% 0 100%; transform-origin:left bottom;
            animation-delay:1.6s;
        }
        .flor-3 .flor-cabeza { width:145px; height:145px; animation-delay:3s; }
        .flor-3 .petalo.exterior {
            width:60px; height:88px; bottom:30px; left:42px;
            background: radial-gradient(ellipse at 50% 30%,#ffe5c5 0%,#ff8a30 55%,#d84315 100%);
        }
        .flor-3 .ext-1{transform:rotate(0deg)}   .flor-3 .ext-2{transform:rotate(72deg)}
        .flor-3 .ext-3{transform:rotate(144deg)} .flor-3 .ext-4{transform:rotate(216deg)}
        .flor-3 .ext-5{transform:rotate(288deg)}
        .flor-3 .petalo.interior {
            width:48px; height:70px; bottom:40px; left:48px;
            background: radial-gradient(ellipse at 50% 35%,#fff0de 0%,#ff6d00 65%,#bf360c 100%);
        }
        .flor-3 .int-1{transform:rotate(36deg)}  .flor-3 .int-2{transform:rotate(108deg)}
        .flor-3 .int-3{transform:rotate(180deg)} .flor-3 .int-4{transform:rotate(252deg)}
        .flor-3 .int-5{transform:rotate(324deg)}
        .flor-3 .centro {
            width:28px; height:28px;
            background: radial-gradient(circle,#fff 0%,#fff9c4 30%,#fdd835 65%,#f9a825 100%);
            box-shadow: 0 0 14px rgba(253,216,53,0.8), inset 0 1px 4px rgba(255,255,255,0.8);
        }
        .flor-3 .flor-cabeza {
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) 3s forwards,
                       mecerOpuesto 4.5s ease-in-out 4.5s infinite alternate;
        }
        @keyframes mecerOpuesto {
            from { transform:scale(1) rotate(4deg); }
            to   { transform:scale(1.04) rotate(-4deg); }
        }

        /* ================================================================
           FLOR 4 â€” Blanca/crema, izquierda extrema
        ================================================================ */
        .flor-4 { left: 3%; }

        .flor-4 .tallo {
            background: linear-gradient(to right,#4a7c23,#6aab30,#4a7c23);
            animation-name: crecerF4; animation-delay:0.8s;
        }
        @keyframes crecerF4 { from{height:0} to{height:240px} }

        .flor-4 .flor-cabeza { width:115px; height:115px; animation-delay:3.3s; }
        .flor-4 .petalo.exterior {
            width:46px; height:68px; bottom:24px; left:34px;
            background: radial-gradient(ellipse at 50% 30%,#ffffff 0%,#ffe8f5 50%,#ffb3d9 100%);
        }
        .flor-4 .ext-1{transform:rotate(0deg)}   .flor-4 .ext-2{transform:rotate(72deg)}
        .flor-4 .ext-3{transform:rotate(144deg)} .flor-4 .ext-4{transform:rotate(216deg)}
        .flor-4 .ext-5{transform:rotate(288deg)}
        .flor-4 .petalo.interior {
            width:36px; height:54px; bottom:30px; left:39px;
            background: radial-gradient(ellipse at 50% 35%,#fff 0%,#ffcce8 60%,#ff80bf 100%);
        }
        .flor-4 .int-1{transform:rotate(36deg)}  .flor-4 .int-2{transform:rotate(108deg)}
        .flor-4 .int-3{transform:rotate(180deg)} .flor-4 .int-4{transform:rotate(252deg)}
        .flor-4 .int-5{transform:rotate(324deg)}
        .flor-4 .centro {
            width:22px; height:22px;
            background: radial-gradient(circle,#fff9c4 0%,#fdd835 50%,#f9a825 100%);
            box-shadow: 0 0 12px rgba(253,216,53,0.8);
        }
        .flor-4 .flor-cabeza {
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) 3.3s forwards,
                       mecer 6s ease-in-out 5s infinite alternate;
        }

        /* ================================================================
           FLOR 5 â€” Roja intensa, derecha extrema
        ================================================================ */
        .flor-5 { right: 3%; }

        .flor-5 .tallo {
            background: linear-gradient(to right,#4a7c23,#6aab30,#4a7c23);
            animation-name: crecerF5; animation-delay:1s;
        }
        @keyframes crecerF5 { from{height:0} to{height:220px} }

        .flor-5 .flor-cabeza { width:110px; height:110px; animation-delay:3.5s; }
        .flor-5 .petalo.exterior {
            width:44px; height:64px; bottom:22px; left:33px;
            background: radial-gradient(ellipse at 50% 30%,#ffb3b3 0%,#e53935 55%,#8b0000 100%);
        }
        .flor-5 .ext-1{transform:rotate(0deg)}   .flor-5 .ext-2{transform:rotate(72deg)}
        .flor-5 .ext-3{transform:rotate(144deg)} .flor-5 .ext-4{transform:rotate(216deg)}
        .flor-5 .ext-5{transform:rotate(288deg)}
        .flor-5 .petalo.interior {
            width:34px; height:50px; bottom:28px; left:38px;
            background: radial-gradient(ellipse at 50% 35%,#ffcccc 0%,#d32f2f 65%,#7f0000 100%);
        }
        .flor-5 .int-1{transform:rotate(36deg)}  .flor-5 .int-2{transform:rotate(108deg)}
        .flor-5 .int-3{transform:rotate(180deg)} .flor-5 .int-4{transform:rotate(252deg)}
        .flor-5 .int-5{transform:rotate(324deg)}
        .flor-5 .centro {
            width:20px; height:20px;
            background: radial-gradient(circle,#fff9c4 0%,#fdd835 50%,#f57f17 100%);
            box-shadow: 0 0 12px rgba(253,216,53,0.8);
        }
        .flor-5 .flor-cabeza {
            animation: abrirFlor 1.2s cubic-bezier(0.175,0.885,0.32,1.275) 3.5s forwards,
                       mecerOpuesto 5.5s ease-in-out 5.2s infinite alternate;
        }

        /* ================================================================
           ANIMACIONES COMPARTIDAS
        ================================================================ */
        @keyframes crecerTalloBase { from{height:0} to{height:350px} }

        @keyframes brotarHoja {
            0%   { opacity:0; transform:scale(0) rotate(-30deg); }
            60%  { opacity:1; transform:scale(1.12) rotate(5deg); }
            100% { opacity:1; transform:scale(1) rotate(0deg); }
        }

        @keyframes abrirFlor {
            0%   { transform:scale(0) rotate(-40deg); opacity:0; }
            60%  { transform:scale(1.1) rotate(6deg); opacity:1; }
            80%  { transform:scale(0.96) rotate(-2deg); }
            100% { transform:scale(1) rotate(0deg); opacity:1; }
        }

        /* ================================================================
           CINTA DEL RAMO
        ================================================================ */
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
        .cinta {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 16px;
            background: linear-gradient(90deg,#f48fb1,#f06292,#e91e8c,#f06292,#f48fb1);
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(233,30,140,0.35);
            z-index: 20;
            opacity: 0;
            animation: aparecerCinta 0.8s ease 3.8s forwards;
        }
        .cinta::before, .cinta::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30px; height: 24px;
            background: linear-gradient(135deg,#f48fb1,#e91e8c);
            border-radius: 50% 50% 0 50%;
            transform-origin: right center;
            box-shadow: 0 2px 8px rgba(233,30,140,0.25);
        }
        .cinta::before {
            right: 100%;
            transform: translateY(-50%) rotate(-30deg);
        }
        .cinta::after {
            left: 100%;
            border-radius: 50% 50% 50% 0;
            transform: translateY(-50%) rotate(30deg);
        }
        @keyframes aparecerCinta {
            from { opacity:0; transform:translateX(-50%) scale(0.7); }
            to   { opacity:1; transform:translateX(-50%) scale(1); }
        }

        /* ================================================================
           DESTELLOS
        ================================================================ */
        .destello {
            position: absolute;
            width: 6px; height: 6px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            animation: parpadeo 2.5s ease-in-out infinite;
            z-index: 6;
        }
        .flor-1 .destello { top:38%; left:46%; animation-delay:0.5s; }
        .flor-2 .destello { top:36%; left:44%; animation-delay:1.1s; width:5px; height:5px; }
        .flor-3 .destello { top:37%; left:45%; animation-delay:0.8s; width:5px; height:5px; }
        @keyframes parpadeo {
            0%,100% { opacity:0; transform:scale(0.6); }
            50%     { opacity:1; transform:scale(1.3); }
        }
    </style>
</head>
<body>

<div class="particulas">
    <span class="particula">flaca</span>
    <span class="particula">mi amor</span>
    <span class="particula">reina de mi corazón</span>
    <span class="particula">estrella</span>
    <span class="particula">flor</span>
    <span class="particula">mi corazón</span>
    <span class="particula">mariposa</span>
    <span class="particula">la niña de mis ojos</span>
    <span class="particula">estrella</span>
    <span class="particula">flor</span>
</div>

<div class="card">
    <div class="container">

        <div class="message">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>

        <div class="ramo">

            <!-- FLOR 4: blanca, izquierda extrema -->
            <div class="flor flor-4">
                <div class="flor-cabeza">
                    <div class="petalo exterior ext-1"></div>
                    <div class="petalo exterior ext-2"></div>
                    <div class="petalo exterior ext-3"></div>
                    <div class="petalo exterior ext-4"></div>
                    <div class="petalo exterior ext-5"></div>
                    <div class="petalo interior int-1"></div>
                    <div class="petalo interior int-2"></div>
                    <div class="petalo interior int-3"></div>
                    <div class="petalo interior int-4"></div>
                    <div class="petalo interior int-5"></div>
                    <div class="centro"></div>
                </div>
                <div class="tallo"></div>
            </div>

            <!-- FLOR 2: lila, izquierda -->
            <div class="flor flor-2">
                <div class="flor-cabeza">
                    <div class="petalo exterior ext-1"></div>
                    <div class="petalo exterior ext-2"></div>
                    <div class="petalo exterior ext-3"></div>
                    <div class="petalo exterior ext-4"></div>
                    <div class="petalo exterior ext-5"></div>
                    <div class="petalo interior int-1"></div>
                    <div class="petalo interior int-2"></div>
                    <div class="petalo interior int-3"></div>
                    <div class="petalo interior int-4"></div>
                    <div class="petalo interior int-5"></div>
                    <div class="centro"></div>
                    <div class="destello"></div>
                </div>
                <div class="tallo">
                    <div class="hoja iz"></div>
                </div>
            </div>

            <!-- FLOR 1: rosa principal, centro -->
            <div class="flor flor-1">
                <div class="flor-cabeza">
                    <div class="petalo exterior ext-1"></div>
                    <div class="petalo exterior ext-2"></div>
                    <div class="petalo exterior ext-3"></div>
                    <div class="petalo exterior ext-4"></div>
                    <div class="petalo exterior ext-5"></div>
                    <div class="petalo interior int-1"></div>
                    <div class="petalo interior int-2"></div>
                    <div class="petalo interior int-3"></div>
                    <div class="petalo interior int-4"></div>
                    <div class="petalo interior int-5"></div>
                    <div class="centro"></div>
                    <div class="destello"></div>
                </div>
                <div class="tallo">
                    <div class="hoja iz"></div>
                    <div class="hoja de"></div>
                </div>
            </div>

            <!-- FLOR 3: coral, derecha -->
            <div class="flor flor-3">
                <div class="flor-cabeza">
                    <div class="petalo exterior ext-1"></div>
                    <div class="petalo exterior ext-2"></div>
                    <div class="petalo exterior ext-3"></div>
                    <div class="petalo exterior ext-4"></div>
                    <div class="petalo exterior ext-5"></div>
                    <div class="petalo interior int-1"></div>
                    <div class="petalo interior int-2"></div>
                    <div class="petalo interior int-3"></div>
                    <div class="petalo interior int-4"></div>
                    <div class="petalo interior int-5"></div>
                    <div class="centro"></div>
                    <div class="destello"></div>
                </div>
                <div class="tallo">
                    <div class="hoja de"></div>
                </div>
            </div>

            <!-- FLOR 5: roja, derecha extrema -->
            <div class="flor flor-5">
                <div class="flor-cabeza">
                    <div class="petalo exterior ext-1"></div>
                    <div class="petalo exterior ext-2"></div>
                    <div class="petalo exterior ext-3"></div>
                    <div class="petalo exterior ext-4"></div>
                    <div class="petalo exterior ext-5"></div>
                    <div class="petalo interior int-1"></div>
                    <div class="petalo interior int-2"></div>
                    <div class="petalo interior int-3"></div>
                    <div class="petalo interior int-4"></div>
                    <div class="petalo interior int-5"></div>
                    <div class="centro"></div>
                </div>
                <div class="tallo"></div>
            </div>

            <div class="cinta"></div>

        </div>

    </div>
</div>
<button onclick="window.location.href='album.php'">Ver Álbum</button>

</body>
</html>