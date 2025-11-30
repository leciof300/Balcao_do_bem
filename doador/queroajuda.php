<?php
// Inclui a conexão com o banco de dados
include_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balcão do Bem - Quero Ajuda</title>

    <!-- Estilos -->
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="mobile2.css" media="(min-width: 768px)">

    <!-- Ícones -->
    <link 
        rel="stylesheet" 
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" 
    />
</head>

<body>
    <header>
        <div class="logo-titulo">
            <img src="../imagens/balcao_logo.png" alt="Balcão do bem logo">
            <h1>Balcão do bem</h1>
        </div>

        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="queroajuda.php" class="ativo">Quero ajuda</a></li> 
                <li><a href="querodoar.php">Quero doar</a></li>
                <li><a href="sobrenos.php">Sobre nós</a></li>
            </ul>
        </nav>
    </header>

    <main class="conteudo">
        <section class="guia">
            <h1>Precisa de ajuda?</h1>
            <h2>Cadastre-se e entraremos em <br> contato</h2>

            <p>Neste cadastro você vai nos dizer do que precisa, assim podemos direcionar nossos esforços de maneira correta.</p>
            <p>Nós ficaremos responsáveis em encontrar instituições ou indivíduos que possam doar.</p>
            <p>Após conseguir o que é pedido, nós também entregaremos os materiais, alimentos ou mão de obra necessária.</p>
        </section>

        <form id="formQueroAjuda" action="backend/processa_ajuda.php" method="POST" novalidate>
            <section class="escolha">
                <!-- Indicador de Etapas (Visual) -->
                <div class="caminho">
                    <h3 class="step active">Necessidade</h3>
                    <h3 class="step">Seus dados</h3>
                    <h3 class="step">O que precisa</h3>
                </div>

                <!-- Etapa 1: Escolha da Necessidade -->
                <div class="step-content" id="etapa-necessidade">
                    <div class="formulario">
                        <div class="opcao">
                            <label for="op1" class="opcconteudo" id="p1">
                                Sou uma pessoa que precisa de ajuda
                                <input type="radio" name="tipo_necessidade" value="1" id="op1" required>
                            </label>
                        </div>
                        <div class="opcao">
                            <label for="op2" class="opcconteudo" id="p2">
                                Minha família precisa de ajuda
                                <input type="radio" name="tipo_necessidade" value="2" id="op2" required>
                            </label>
                        </div>
                        <div class="opcao">
                            <label for="op3" class="opcconteudo" id="p3">
                                Represento uma instituição
                                <input type="radio" name="tipo_necessidade" value="3" id="op3" required>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Etapa 2: Dados Pessoais -->
                <div class="step-content" id="etapa-dados" style="display: none;">
                    <input type="text" name="nome" id="nome" placeholder="Seu nome completo" required>
                    <input type="email" name="email" id="email" placeholder="Seu melhor e-mail" required>
                    <input type="tel" name="telefone" id="telefone" placeholder="Seu telefone (com DDD)" required>
                </div>

                <!-- Etapa 3: Descrição -->
                <div class="step-content" id="etapa-descricao" style="display: none;">
                    <textarea name="descricao" id="descricao" rows="5" placeholder="Descreva com detalhes do que você ou sua instituição precisa..." required></textarea>
                </div>

                <!-- Botões de Navegação -->
                <div class="botoes">
                    <button type="button" id="botaoCancelar">Cancelar</button>
                    <button type="submit" id="botaoContinuar">
                        <img src="../imagens/botao_icon.png" alt="ícone de continuação">
                        Continuar
                    </button>
                </div>
            </section>
        </form>
    </main>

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

    <script src="script2.js"></script>
</body>
</html>
