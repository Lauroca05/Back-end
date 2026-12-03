document.addEventListener('DOMContentLoaded', () => {
    // 1. Filtros do Mural de Vitoriosos
    const inputBusca = document.getElementById('busca-vitorioso');
    const selectDistrito = document.getElementById('filtro-distrito');
    const checkMassacre = document.getElementById('filtro-massacre');
    const cards = document.querySelectorAll('.card-vitorioso');

    function filtrarVitoriosos() {
        const termo = inputBusca.value.trim().toLowerCase();
        const distrito = selectDistrito.value;
        const apenasMassacre = checkMassacre.checked;

        cards.forEach(card => {
            const cardNome = card.dataset.nome;
            const cardDistrito = card.dataset.distrito;
            const cardMassacre = card.dataset.massacre === '1';

            const bateTexto = cardNome.includes(termo);
            const bateDistrito = (distrito === 'todos') || (cardDistrito === distrito);
            const bateMassacre = !apenasMassacre || cardMassacre;

            card.style.display = (bateTexto && bateDistrito && bateMassacre) ? 'flex' : 'none';
        });
    }

    inputBusca.addEventListener('input', filtrarVitoriosos);
    selectDistrito.addEventListener('change', filtrarVitoriosos);
    checkMassacre.addEventListener('change', filtrarVitoriosos);

    // 2. Upload de Foto do Tributo direto pelo navegador
    const formUpload = document.getElementById('form-upload-foto');
    const feedbackUpload = document.getElementById('feedback-upload');

    formUpload.addEventListener('submit', async (e) => {
        e.preventDefault();
        feedbackUpload.textContent = 'Arquivando retrato oficial no Ministério...';
        feedbackUpload.style.color = 'var(--ouro)';

        const formData = new FormData(formUpload);

        try {
            const resp = await fetch('upload_foto.php', {
                method: 'POST',
                body: formData
            });
            const resultado = await resp.json();

            if (!resp.ok || !resultado.sucesso) {
                throw new Error(resultado.erro || 'Erro ao enviar foto.');
            }

            // Atualiza a foto imediatamente no card sem recarregar a página
            const cardAlvo = document.getElementById(`card-${resultado.tributo_id}`);
            if (cardAlvo) {
                const img = cardAlvo.querySelector('.card-foto');
                const placeholder = cardAlvo.querySelector('.foto-placeholder');
                img.src = resultado.caminho;
                img.style.display = 'block';
                placeholder.style.display = 'none';

                // Atualiza o JSON embutido no card para o modal também abrir com a foto nova
                const dados = JSON.parse(cardAlvo.dataset.json);
                dados.foto = resultado.caminho;
                cardAlvo.dataset.json = JSON.stringify(dados);
            }

            formUpload.reset();
            feedbackUpload.textContent = 'Retrato oficial salvo e vinculado ao dossiê com sucesso!';
            feedbackUpload.style.color = '#4ade80';
        } catch (erro) {
            feedbackUpload.textContent = erro.message;
            feedbackUpload.style.color = '#f87171';
        }
    });

    // 3. Modal de Dossiê do Vitorioso
    const modal = document.getElementById('modal-dossie');
    const btnFecharModal = document.getElementById('fechar-modal');

    document.querySelectorAll('.btn-detalhes').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const card = e.target.closest('.card-vitorioso');
            const dados = JSON.parse(card.dataset.json);

            const modalFoto = document.getElementById('modal-foto');
            if (dados.foto) {
                modalFoto.src = dados.foto;
                modalFoto.alt = `Retrato de ${dados.nome}`;
                modalFoto.style.display = 'block';
                modalFoto.onerror = () => { modalFoto.style.display = 'none'; };
            } else {
                modalFoto.style.display = 'none';
            }

            document.getElementById('modal-distrito').textContent = `DISTRITO ${dados.distrito}`;
            document.getElementById('modal-nome').textContent = dados.nome;
            document.getElementById('modal-edicao').textContent = dados.edicao;
            document.getElementById('modal-status').textContent = dados.status;
            document.getElementById('modal-arma').textContent = dados.arma_estrategia;
            document.getElementById('modal-feito').textContent = dados.feito;

            modal.classList.add('ativo');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    function fecharModal() {
        modal.classList.remove('ativo');
        modal.setAttribute('aria-hidden', 'true');
    }

    btnFecharModal.addEventListener('click', fecharModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) fecharModal();
    });

    // 4. Envio de Patrocínio
    const formPatrocinio = document.getElementById('form-patrocinio');
    const feedback = document.getElementById('feedback-patrocinio');
    const listaFeed = document.getElementById('lista-patrocinios');

    formPatrocinio.addEventListener('submit', async (e) => {
        e.preventDefault();
        feedback.textContent = 'Transmitindo sinal para a arena...';
        feedback.style.color = 'var(--ouro)';

        const formData = new FormData(formPatrocinio);

        try {
            const resposta = await fetch('processa_patrocinio.php', {
                method: 'POST',
                body: formData
            });
            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(resultado.erro || 'Erro na transmissão.');
            }

            const reg = resultado.registro;
            const novoItem = document.createElement('div');
            novoItem.className = 'item-feed';
            novoItem.innerHTML = `
                <div class="feed-topo">
                    <strong>${escapeHtml(reg['cidadão'])}</strong>
                    <span>${escapeHtml(reg.id)}</span>
                </div>
                <p class="feed-destino">Enviou <strong>${escapeHtml(reg.item)}</strong> para <em>${escapeHtml(reg.tributo)}</em></p>
                <blockquote>“${escapeHtml(reg.mensagem)}”</blockquote>
                <small>${escapeHtml(reg.data)}</small>
            `;

            listaFeed.prepend(novoItem);
            formPatrocinio.reset();
            feedback.textContent = 'Paraquedas prateado enviado com sucesso à arena!';
            feedback.style.color = '#4ade80';
        } catch (erro) {
            feedback.textContent = erro.message;
            feedback.style.color = '#f87171';
        }
    });

    // 5. Interferência Rebelde
    const btnInterferencia = document.getElementById('btn-interferencia');
    const tituloPrincipal = document.getElementById('titulo-principal');
    let modoRebelde = false;

    btnInterferencia.addEventListener('click', () => {
        modoRebelde = !modoRebelde;
        document.body.classList.toggle('tema-rebelde', modoRebelde);

        if (modoRebelde) {
            tituloPrincipal.textContent = 'SE NÓS QUEIMARMOS, VOCÊS QUEIMAM CONOSCO';
            btnInterferencia.textContent = 'Restaurar Sinal da Capital';
        } else {
            tituloPrincipal.textContent = 'A GLÓRIA DE PANEM';
            btnInterferencia.textContent = 'Sinal Pirata [D-13]';
        }
    });

    function escapeHtml(texto) {
        const div = document.createElement('div');
        div.textContent = texto;
        return div.innerHTML;
    }
});