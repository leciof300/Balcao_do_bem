<?php
// Inclui a conexão com o banco de dados
include_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="geral.css">
    <link rel="stylesheet" href="sobre-nos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Balcão do Bem - Sobre Nós</title>
    <style>
        :root {
            --cor-principal: #0E8785;
            --cor-secundaria: #E7B923;
            --cor-texto: #37343C;
            --fundo: #EBEBEB;
        }

        body {
            font-family: "Josefin Slab", serif;
            background-color: var(--fundo);
            margin: 0;
            padding: 0;
        }

        /* ===== HEADER ===== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            height: 70px;
            background-color: rgba(14, 135, 133, 0.16);
        }

        .logo-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-titulo img {
            width: 50px;
            height: 50px;
        }

        .logo-titulo h1 {
            font-family: "Josefin Sans", sans-serif;
            color: var(--cor-secundaria);
            font-size: 24px;
            font-weight: 400;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 40px;
        }

        nav a {
            text-decoration: none;
            color: var(--cor-texto);
            font-size: 16px;
            font-weight: 500;
        }

        nav a:hover,
        nav a.ativo {
            color: var(--cor-principal);
            font-weight: 700;
        }

        /* ===== TÍTULO ===== */
        .titulo {
            text-align: center;
            font-size: 42px;
            color: var(--cor-principal);
            margin: 40px 0;
        }

        /* ===== CONTEÚDO ===== */
        .conteudo {
            max-width: 800px;
            margin: 0 auto 60px auto;
            padding: 0 20px;
            font-size: 18px;
            line-height: 1.6;
            text-align: justify;
            color: var(--cor-texto);
        }

        /* ===== IMAGENS ===== */
        .imagens {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 60px;
        }

        .imagens img {
            max-width: 300px;
            width: 100%;
            display: block;
            animation: moverEsquerdaDireita 6s ease-in-out infinite alternate;
        }

        @keyframes moverEsquerdaDireita {
            0% { transform: translateX(0); }
            50% { transform: translateX(-20px); }
            100% { transform: translateX(0); }
        }

        /* ===== FOOTER ===== */
        footer {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            padding: 15px 40px;
            background-color: rgba(14, 135, 133, 0.08);
            flex-wrap: wrap;
        }

        footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--cor-texto);
            font-family: "Josefin Sans", sans-serif;
            font-size: 16px;
        }

        footer a:hover {
            color: var(--cor-principal);
        }

        #iniciativa {
            font-family: "Josefin Sans", sans-serif;
            font-size: 16px;
            color: var(--cor-texto);
            font-weight: 800;
        }

        /* ===== RESPONSIVIDADE ===== */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 20px;
            }

            .imagens {
                flex-direction: column;
            }

            .imagens img {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo-titulo">
       <img src="../imagens/balcao_logo.png" alt="Logo do Balcão do Bem">
       <h1>Balcão do Bem</h1>
    </div>
    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="queroajuda.php">Quero ajuda</a></li>
            <li><a href="querodoar.php">Quero doar</a></li>
            <li><a href="sobrenos.php" class="ativo">Sobre nós</a></li>
        </ul>
    </nav>
</header>

<h2 class="titulo">Sobre nós</h2>

<section class="conteudo">
  <p>
      O Balcão do Bem é uma iniciativa que conecta quem deseja ajudar com quem precisa.
        Nosso objetivo é criar uma rede solidária, simples e acessível, onde doadores e
        pessoas em situação de vulnerabilidade possam se encontrar com segurança e
        transparência.
        </p>
</section>

<div class="imagens"></div>
    <img src="../imagens/card-1.png" alt="mulher doando">
    <img src="../imagens/card-2.png" alt="doação de comida">
    <img src="../imagens/card-3.png" alt="homens recebendo doações">
    
</div>

<footer>
    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
    <span id="iniciativa">Iniciativa FEEGO</span>
</footer>

</body>
</html>
