document.addEventListener('DOMContentLoaded', function () {
    // Controle de etapas (front-end)
    let etapaAtual = 1;
    const totalEtapas = 3; // 1 = escolha, 2 = dados, 3 = descrição

    // Elementos do DOM
    const form = document.getElementById('formQueroAjuda');
    const botaoContinuar = document.getElementById('botaoContinuar');
    const botaoCancelar = document.getElementById('botaoCancelar');
    
    const stepIndicators = document.querySelectorAll('.caminho .step');
    const stepContents = [
        document.getElementById('etapa-necessidade'),
        document.getElementById('etapa-dados'),
        document.getElementById('etapa-descricao')
    ];

    // Mostra somente a etapa atual
    function mostrarEtapa(n) {
        stepContents.forEach((el, idx) => {
            if (el) el.style.display = (idx === n - 1) ? 'block' : 'none';
        });

        // Atualiza indicador visual
        stepIndicators.forEach((el, idx) => {
            el.classList.toggle('active', idx < n);
        });

        // Muda texto do botão de submit se estiver na última etapa
        if (n === totalEtapas) {
            botaoContinuar.innerHTML = '<img src="../imagens/botao_icon.png" alt="ícone"> Enviar Pedido';
        } else {
            botaoContinuar.innerHTML = '<img src="../imagens/botao_icon.png" alt="ícone"> Continuar';
        }
    }

    // Valida a etapa atual (front-end)
    function validarEtapa(n) {
        if (n === 1) {
            const sel = document.querySelector('input[name="tipo_necessidade"]:checked');
            if (!sel) { alert('Por favor, selecione uma opção para continuar.'); return false; }
        }
        if (n === 2) {
            const nome = document.getElementById('nome').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefone = document.getElementById('telefone').value.trim();
            if (!nome || !email || !telefone) { alert('Por favor, preencha todos os seus dados.'); return false; }
        }
        if (n === 3) {
            const desc = document.getElementById('descricao').value.trim();
            if (!desc) { alert('Por favor, descreva o que você precisa.'); return false; }
        }
        return true;
    }

    // Intercepta submit do form para gerenciar as etapas
    form.addEventListener('submit', async function (e) {
        e.preventDefault(); // Previne o envio padrão do formulário

        if (!validarEtapa(etapaAtual)) return;

        // Se não estiver na última etapa, apenas avança
        if (etapaAtual < totalEtapas) {
            etapaAtual++;
            mostrarEtapa(etapaAtual);
            return;
        }

        // Se estiver na última etapa, envia os dados para o backend
        const formData = new FormData(form);
        botaoContinuar.disabled = true;
        botaoContinuar.innerHTML = 'Enviando...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            alert(result.message); // Exibe a resposta do servidor
            if (result.success) {
                form.reset();
                etapaAtual = 1;
                mostrarEtapa(etapaAtual);
            }
        } catch (error) {
            alert('Ocorreu um erro de comunicação. Tente novamente.');
        } finally {
            botaoContinuar.disabled = false;
            mostrarEtapa(etapaAtual); // Restaura o texto do botão
        }
    });

    // Botão cancelar: limpa e volta para a etapa 1
    botaoCancelar.addEventListener('click', function () {
        form.reset();
        etapaAtual = 1;
        mostrarEtapa(etapaAtual);
    });

    // Inicializa mostrando a primeira etapa
    mostrarEtapa(etapaAtual);
});
