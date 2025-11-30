<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- ===== METADADOS E LINKS EXTERNOS ===== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balcão do Bem - Quero Doar</title>
    <script src="doador.js" defer></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <!-- ===== CABEÇALHO DA PÁGINA ===== -->
    <header>
        <div class="logo-titulo">
           <img src="../imagens/balcao_logo.png" alt="Logo do Balcão do Bem">
           <h1>Balcão do Bem</h1>
        </div>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                 <li><a href="queroajuda.php">Quero ajuda</a></li>
                 <li><a href="querodoar.php" class="ativo">Quero doar</a></li> 
                  <li><a href="sobrenos.php">Sobre nós</a></li>
            </ul>
        </nav>
    </header>

    <!-- ===== CONTEÚDO PRINCIPAL DA PÁGINA ===== -->
    <main>
        <div class="conteudo-principal">
            <section class="texto-lado">
                <h2>Seja um doador</h2>
                <h3>Cadastre-se e nos ajude</h3>
                <p>
                    Neste cadastro você vai nos dizer como pode ajudar, seja com quantias em dinheiro, bens ou serviços.<br><br>
                    Nós ficamos responsáveis em encontrar instituições ou indivíduos que possuem a necessidade que você pode resolver.<br><br>
                    Após encontrar quem necessita de sua ajuda, entraremos em contato para mediar essa entrega.<br><br>
                    Caso queira doar seu tempo, seu perfil será armazenado e entraremos em contato quando necessário.
                </p>
            </section>

            <section class="form-lado">                
                <div class="etapas">
                    <div class="etapa ativa">
                       <span class="numero">1</span>
                       <span class="texto">Seus dados</span>
                    </div>
                    <div class="etapa">
                       <span class="numero">2</span>
                       <span class="texto">O que deseja doar</span>
                    </div>
                    <div class="etapa">
                       <span class="numero">3</span>
                       <span class="texto">Como doar</span>
                    </div>
                </div>

                <form class="cadastro-form" id="form-doacao" novalidate action="" method="post">
                   <div class="etapa-form ativa" id="etapa1">
                        <div class="campo">
                          <label for="nome">Nome</label>
                          <input type="text" id="nome" name="nome" placeholder="Digite o nome" required>
                          <small class="error-msg"></small>
                       </div>

                        <div class="campo">
                         <label for="telefone">Telefone</label>
                         <input type="tel" id="telefone" name="telefone" placeholder="00 00000-0000" required>
                         <small class="error-msg"></small>
                       </div>
                        
                        <div class="campo">
                         <label for="email">E-mail</label>
                         <input type="email" id="email" name="email" placeholder="email@exemplo.com" required>
                         <small class="error-msg"></small>
                        </div>

                        <div class="form-buttons">
                         <button type="reset" class="cancelar">Cancelar</button>
                         <button type="button" class="continuar">
                            <span class="circulo-seta">
                              <i class="fas fa-arrow-right"></i>
                            </span>Continuar
                         </button>
                        </div>
                   </div>

                    <div class="etapa-form" id="etapa2">
                       <div class="opcoes-doacao">
                            <div class="opcao" data-tipo="dinheiro">
                               <div class="icone-texto">
                                   <i class="fas fa-money-bill-wave"></i>
                                    <div>
                                      <h4>Quantia em dinheiro</h4>
                                      <p>Doações em pix, com upload de comprovante</p>
                                   </div>
                                </div>
                                 <span class="radio"></span>
                             </div>

                            <div class="opcao" data-tipo="produtos">
                                <div class="icone-texto">
                                  <i class="fas fa-box"></i>
                                    <div>
                                     <h4>Produtos e alimentos</h4>
                                     <p>Alimentos e itens variados</p>
                                    </div>
                                </div>
                                     <span class="radio"></span>
                            </div>

                            <div class="opcao" data-tipo="serviço">
                                <div class="icone-texto">
                                    <i class="fas fa-hands-helping"></i>
                                    <div>
                                     <h4>Serviços e mão de obra</h4>
                                     <p>Se disponibilizar para ajudar com o seu trabalho</p>
                                    </div>
                                </div>
                                     <span class="radio"></span>
                            </div>
                        </div>

<div class="detalhes-doacao">
  <div class="detalhe tipo-dinheiro">
    <h4>Doação em Dinheiro</h4>
    <label for="valor-doacao">Valor (R$):</label>
    <input type="number" id="valor-doacao" name="valor" placeholder="Ex: 150.00" min="1" required>

    <label for="comprovante">Comprovante do PIX:</label>
    <input type="file" id="comprovante" name="comprovante" accept="image/*,application/pdf">
  </div>

  <div class="detalhe tipo-produtos">
    <h4>Produtos e Alimentos</h4>
    <label for="lista-produtos">Descreva o que deseja doar:</label>
    <textarea id="lista-produtos" name="produtos" rows="4" placeholder="Ex: arroz, feijão, roupas..." required></textarea>
  </div>

  <div class="detalhe tipo-servico">
    <h4>Serviços e Mão de Obra</h4>
    <label for="descricao-servico">Descreva o serviço que pode oferecer:</label>
    <textarea id="descricao-servico" name="servico" rows="4" placeholder="Ex: conserto elétrico, transporte, atendimento médico..." required></textarea>

    <label for="disponibilidade">Disponibilidade:</label>
    <input type="text" id="disponibilidade" name="disponibilidade" placeholder="Ex: finais de semana, período da manhã...">
  </div>
</div>

<div class="form-buttons">
  <button type="button" class="cancelar">Cancelar</button>
  <button type="button"class="continuar">
   <span class="circulo-seta">
   <i class="fas fa-arrow-right"></i>
   </span>Continuar
  </button>
</div>
</div>

<div class="etapa-form" id="etapa3">
      <h3>Como deseja doar?</h3>
        <label for="detalhes">Descreva sua doação:</label>
         <textarea id="detalhes" name="detalhes" rows="4" required></textarea>
    <div class="form-buttons">
        <button type="button" class="cancelar" id="voltaretapa2">Voltar</button>
        <button type="button" class="continuar" name="finalizar" onclick="finalizarDoacao()">Continuar</button>
    </div>
</div>

<div class="etapa-form" id="etapa4">
    <h3>MUITO OBRIGADO!</h3>
   <p>Obrigado por nos ajudar, em breve você recebera um e-mail confirmando seu cadastro e entraremos em contato em breve.</p>
    <div class="form-buttons">
      <button type="button" class="voltar-inicio">Voltar ao Início</button>
      <button type="button" class="nova-doacao">Fazer outra doação</button>
    </div>
</div>
</form>
</section>
</div>
</main>

<footer>
    <div class="footer-container">
      <div>
        <a href="#" target="_blank" aria-label="Instagram">
          <i class="fab fa-instagram"></i> Instagram
        </a>
        <a href="#" target="_blank" aria-label="Facebook">
          <i class="fab fa-facebook"></i> Facebook
        </a>
      </div>
      <span class="creditos">Iniciativa FEEGO</span>
    </div>
</footer>

</body>
</html>
