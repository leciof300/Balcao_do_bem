// ===== SELEÇÃO DE ELEMENTOS DO DOM =====
// Pega os elementos principais do formulário que serão manipulados
const form = document.getElementById("form-doacao");
const etapasForm = document.querySelectorAll(".etapa-form");
const etapasTopo = document.querySelectorAll(".etapa");
let etapaAtual = 0; // Variável para controlar qual etapa está visível. Começa na primeira (índice 0).

// ===== FUNÇÃO PARA MOSTRAR A ETAPA CORRETA =====
function mostrarEtapa(index) {
  // Esconde todas as seções do formulário
  etapasForm.forEach((etapa, i) => {
    etapa.classList.toggle("ativa", i === index);
  });

  etapasTopo.forEach((etapa, i) => {
    etapa.classList.remove("ativa", "concluida");
    if (i < index) etapa.classList.add("concluida");
    else if (i === index) etapa.classList.add("ativa");
  });
}

// ====== BOTÕES CONTINUAR ======
document.querySelectorAll(".continuar").forEach(btn => {
  btn.addEventListener("click", () => {
    let validarEtapa1Ativa = true;

    if (etapaAtual === 0 && validarEtapa1Ativa && !validarEtapa1()) return;
    if (etapaAtual === 2 && !validarEtapa3()) return;
    // Adicionado: Ao sair da etapa 2, preenche o campo de detalhes final
    if (etapaAtual === 1 && !preencherDetalhesFinais()) {
      return; // Impede o avanço se nenhuma opção foi selecionada
    }

    if (etapaAtual < etapasForm.length - 1) {
      etapaAtual++;
      mostrarEtapa(etapaAtual);
    }
  });
});

// ====== BOTÕES CANCELAR ======
// Reseta o formulário e volta para a primeira etapa
document.querySelectorAll(".cancelar").forEach(btn => {
  btn.addEventListener("click", () => {
    form.reset(); // Limpa todos os campos do formulário
    etapaAtual = 0;
    mostrarEtapa(etapaAtual);
  });
});


// ===== LÓGICA DA ETAPA 2 (OPÇÕES DE DOAÇÃO) =====
const opcoes = document.querySelectorAll(".opcao");
const detalhes = document.querySelectorAll(".detalhes-doacao .detalhe");
const campoDetalhes = document.getElementById("detalhes");
let tipoSelecionado = null;

opcoes.forEach(opcao => { // Para cada opção de doação (dinheiro, produtos, serviço)
  opcao.addEventListener("click", () => {
    // Remove seleção anterior
    opcoes.forEach(o => o.classList.remove("ativa"));
    detalhes.forEach(d => d.classList.remove("ativo"));

    // Marca a atual
    opcao.classList.add("ativa");
    tipoSelecionado = opcao.getAttribute("data-tipo");

    // Mostra os campos correspondentes
    document
      .querySelector(`.tipo-${tipoSelecionado}`)
      .classList.add("ativo");

    // Preenche automaticamente o campo de descrição da etapa 3 com base na escolha
    if (tipoSelecionado === "dinheiro") {
      campoDetalhes.value = "Doação em dinheiro via PIX.";
    } else if (tipoSelecionado === "produtos") {
      campoDetalhes.value = "Doação de produtos e alimentos.";
    } else if (tipoSelecionado === "serviço") {
      campoDetalhes.value = "Disponibilidade para oferecer um serviço.";
    }
  });
});

// ===== BOTÃO DE VOLTAR (NA ETAPA 3) =====
document.getElementById("voltaretapa2").addEventListener("click", () => {
    etapaAtual = 1; // Força o retorno para a etapa 2 (índice 1)
    mostrarEtapa(etapaAtual);
});

// ===== FUNÇÃO PARA PREENCHER OS DETALHES FINAIS ANTES DE IR PARA ETAPA 3 =====
function preencherDetalhesFinais() {
  if (!tipoSelecionado) {
    alert("Por favor, selecione um tipo de doação para continuar.");
    return false;
  }

  let descricaoFinal = "";
  // Constrói a descrição com base no tipo de doação e nos campos preenchidos
  if (tipoSelecionado === "dinheiro") {
    const valor = document.getElementById("valor-doacao").value;
    descricaoFinal = `Doação em dinheiro no valor de R$ ${valor || 'não informado'}.`;
  } else if (tipoSelecionado === "produtos") {
    const produtos = document.getElementById("lista-produtos").value;
    if (!produtos.trim()) {
      alert("Por favor, descreva os produtos que deseja doar.");
      return false;
    }
    descricaoFinal = `Doação de produtos: ${produtos}`;
  } else if (tipoSelecionado === "serviço") {
    const servico = document.getElementById("descricao-servico").value;
    const disponibilidade = document.getElementById("disponibilidade").value;
    if (!servico.trim()) {
      alert("Por favor, descreva o serviço que pode oferecer.");
      return false;
    }
    descricaoFinal = `Oferta de serviço: ${servico}. Disponibilidade: ${disponibilidade || 'não informada'}.`;
  }

  // Preenche o campo de texto da etapa 3 com a descrição construída
  document.getElementById("detalhes").value = descricaoFinal;
  return true;
}

// ===== FUNÇÃO DE VALIDAÇÃO DA ETAPA 1 (DADOS PESSOAIS) =====
function validarEtapa1() {
  let formValido = true;

  const nome = document.getElementById("nome");
  const telefone = document.getElementById("telefone");
  const email = document.getElementById("email");

  // Limpa mensagens de erro antigas antes de validar novamente
  document.querySelectorAll(".error-msg").forEach(msg => msg.textContent = "");

  // Validação do Nome: não pode estar vazio
  if (!nome.value.trim()) {
    nome.nextElementSibling.textContent = "Por favor, insira seu nome.";
    formValido = false;
  }

  // Validação do Telefone: deve ter entre 8 e 15 dígitos numéricos
  const telRegex = /^\d{8,15}$/;
  const telValue = telefone.value.replace(/\D/g, ""); // remove caracteres não numéricos
  if (!telefone.value.trim()) {
    telefone.nextElementSibling.textContent = "Por favor, insira seu telefone.";
    formValido = false;
  } else if (!telRegex.test(telValue)) {
    telefone.nextElementSibling.textContent = "Telefone inválido. Use apenas números (8-15 dígitos).";
    formValido = false;
  }

  // Email
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email.value.trim()) {
    email.nextElementSibling.textContent = "Por favor, insira seu email.";
    formValido = false;
  } else if (!emailRegex.test(email.value.trim())) {
    email.nextElementSibling.textContent = "Email inválido.";
    formValido = false;
  }

  return formValido;
}

// ===== FUNÇÃO DE VALIDAÇÃO DA ETAPA 3 (DESCRIÇÃO) =====
function validarEtapa3() {
  const detalhes = document.getElementById("detalhes");
  if (!detalhes.value.trim()) {
    // Você pode substituir este alerta por uma mensagem de erro mais elegante, como na etapa 1
    alert("Por favor, descreva sua doação.");
    return false;
  }
  return true;
}

// ===== FUNÇÃO PARA FINALIZAR (APENAS MOSTRA A ETAPA 4) =====
async function finalizarDoacao() {
  const formData = new FormData(form);
  formData.append('tipo_doacao', tipoSelecionado);

  // Adiciona o botão continuar para dar feedback de "carregando"
  const btnContinuarFinal = document.querySelector('#etapa3 .continuar');
  const originalBtnText = btnContinuarFinal.innerHTML;
  btnContinuarFinal.disabled = true;
  btnContinuarFinal.innerHTML = 'Enviando...';

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: formData,
    });

    const result = await response.json();

    if (result.success) {
      // Vai para a etapa 4 (mensagem de obrigado)
      etapaAtual = 3;
      mostrarEtapa(etapaAtual);
    } else {
      // Exibe a mensagem de erro retornada pelo backend
      alert(`Erro: ${result.message}`);
    }
  } catch (error) {
    alert('Ocorreu um erro de comunicação. Tente novamente.');
  } finally {
    btnContinuarFinal.disabled = false;
    btnContinuarFinal.innerHTML = originalBtnText;
  }
}

// ===== MÁSCARA AUTOMÁTICA PARA O CAMPO DE TELEFONE =====
const telefoneInput = document.getElementById("telefone");

telefoneInput.addEventListener("input", (e) => {
  let valor = e.target.value.replace(/\D/g, ""); // só números

  // Limita no máximo 11 dígitos (DDD + número)
  if (valor.length > 11) valor = valor.slice(0, 11);

  let formatado = "";

  if (valor.length > 0) formatado = valor.substring(0, 2); // DDD
  if (valor.length > 2 && valor.length <= 7)
    formatado += " " + valor.substring(2); // até 7 dígitos
  if (valor.length > 7)
    formatado +=
      " " + valor.substring(2, 7) + "-" + valor.substring(7, 11); // separa com hífen

  e.target.value = formatado;
});

// ===== INICIALIZAÇÃO =====
// Garante que a primeira etapa seja mostrada assim que a página carregar
document.addEventListener("DOMContentLoaded", () => {
    mostrarEtapa(0);
});

// ===== BOTÕES DA TELA FINAL (ETAPA 4) =====
document.querySelector(".voltar-inicio").addEventListener("click", () => {
    window.location.href = "home.html"; // Altere aqui para o link da sua página inicial
});

document.querySelector(".nova-doacao").addEventListener("click", () => {
    location.reload(); // Recarrega a página para iniciar um novo cadastro
});
