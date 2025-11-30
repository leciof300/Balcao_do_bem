<?php
// Inclui a conexão com o banco de dados
// include_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <title>Balcão do Bem - Home</title>
</head>
<body>

<header>
    <div class="logo-titulo">
        <img src="../imagens/balcao_logo.png" alt="logo balcão do bem">
        <h1>Balcão do Bem</h1>
    </div>
    <span id="menu" class="material-symbols-outlined">menu</span>
    <nav>
        <ul>
            <li><a href="home.php" class="ativo">Home</a></li>
          <li><a href="queroajuda.php">Quero ajuda</a></li>
           <li><a href="querodoar.php">Quero ajuda</a></li>
           <li><a href="sobrenos.php">Sobre nós</a></li>
           
            
        </ul>
    </nav>
</header>

<h1 class="titulo">Sinta-se em casa</h1>

<div class="conteudo">
    <div class="paragrafo">
        <p>Conectamos quem precisa com quem pode ajudar.</p>
        <br>
        <p>Nossa missão é facilitar a união de pessoas através do balcão do bem, um ambiente virtual de cadastros de doadores e pessoas que necessitam de ajuda.</p>
    </div>

    <div class="botao">
        <a href="querodoar.php"><button class="doar">Quero doar</button></a>
        <a href="queroajuda.php"><button class="ajuda">Quero ajuda</button></a>
        <button class="mais" onclick="rolarParaSobre()">Saber mais</button>
    </div>
</div>

<div class="imagens">
    <img src="../imagens/card-1.png" alt="mulher doando">
    <img src="../imagens/card-2.png" alt="doação de comida">
    <img src="../imagens/card-3.png" alt="homens recebendo doações">
    <img src="../imagens/card-4.png" alt="te">
    <img src="../imagens/card-5.png" alt="tf">
    <img src="../imagens/card-6.png" alt="tf">
    <img src="../imagens/card-7.png" alt="tf">
    <img src="../imagens/card-8.png" alt="tf">
</div>

<section id="sobre">
    <h2>Sobre o Balcão do Bem</h2>
    <p>
        O Balcão do Bem é uma iniciativa que conecta quem deseja ajudar com quem precisa.
        Nosso objetivo é criar uma rede solidária, simples e acessível, onde doadores e
        pessoas em situação de vulnerabilidade possam se encontrar com segurança e
        transparência.
    </p>
</section>

<footer>
    <a href="#">
        <img src="../imagens/instagram_logo.png" alt="logo instagram">
        <p>Instagram</p>
    </a>

    <a href="#">
        <img src="../imagens/Facebook_logo.png" alt="logo facebook">
        <p>Facebook</p>
    </a>

    <p id="iniciativa">Iniciativa FEEGO</p>
</footer>

<script>
function rolarParaSobre() {
    const secao = document.getElementById("sobre");
    secao.scrollIntoView({ behavior: "smooth" });
}

// Menu mobile toggle
const menuIcon = document.getElementById('menu');
const nav = document.querySelector('header nav');
menuIcon.addEventListener('click', () => {
    nav.classList.toggle('aberto');
});
</script>

</body>
</html>
