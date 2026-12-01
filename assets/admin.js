(() => {
    'use strict';
    const painel = document.getElementById('pausa-site-painel');
    if (!painel) return;
    const buscar = s => painel.querySelector(s);
    const todos = s => Array.from(painel.querySelectorAll(s));
    const valor = id => buscar('#ps-' + id).value;
    const secoes = todos('[data-section]');
    const abas = todos('[data-tab]');
    const abrir = nome => {
        abas.forEach(aba => { const atual = aba.dataset.tab === nome; aba.classList.toggle('is-current', atual); aba.setAttribute('aria-pressed', String(atual)); });
        secoes.forEach(secao => { secao.hidden = secao.dataset.section !== nome; });
    };
    abas.forEach(aba => aba.addEventListener('click', () => abrir(aba.dataset.tab)));
    painel.addEventListener('invalid', evento => { const secao = evento.target.closest('[data-section]'); if (secao) abrir(secao.dataset.section); }, true);
    abrir('geral');
    const sugestoes = JSON.parse(document.getElementById('ps-sugestoes-dados').textContent);
    let modoSugestoes = '';
    const marcaPadrao = buscar('#ps-mini-brand').textContent;
    const cores = {aurora:['#101b38','#234864'],oceano:['#082f49','#155e75'],violeta:['#24143f','#55338e'],floresta:['#082e28','#17674f'],solar:['#482323','#92400e'],noite:['#111827','#111827'],claro:['#f1f5f9','#f1f5f9']};
    const fontes = {sistema:'system-ui,sans-serif',sans:'Arial,sans-serif',serif:'Georgia,serif',mono:'monospace'};
    const atualizar = () => {
        const modo = buscar('[name="pausa[modo]"]:checked');
        const fundo = buscar('[name="pausa[fundo]"]:checked').value;
        buscar('#ps-titulo').placeholder = modo.dataset.title;
        buscar('#ps-texto').placeholder = modo.dataset.text;
        buscar('#ps-etapas').placeholder = modo.dataset.steps;
        buscar('#ps-mini-brand').textContent = valor('marca') || marcaPadrao;
        buscar('#ps-mini-icone').className = 'ps-mini-icone dashicons ' + ({manutencao:'dashicons-admin-tools',atualizacao:'dashicons-update',construcao:'dashicons-hammer'}[modo.value]);
        if (modoSugestoes !== modo.value) {
            modoSugestoes = modo.value;
            const opcoes = sugestoes[modo.value];
            const grupos = {titulo:opcoes.titulos,texto:opcoes.textos,rodape:opcoes.rodapes,etapas:opcoes.listas};
            Object.entries(grupos).forEach(([campo, lista]) => {
                const bloco = buscar('[data-sugestoes="' + campo + '"]');
                bloco.replaceChildren();
                const rotulo = document.createElement('small'); rotulo.textContent = 'Sugestões prontas:'; bloco.append(rotulo);
                lista.forEach((item, i) => {
                    const botao = document.createElement('button'); botao.type = 'button';
                    const texto = Array.isArray(item) ? item.join('\n') : item;
                    botao.textContent = Array.isArray(item) ? 'Lista ' + (i + 1) + ' · ' + item[0] + '…' : item;
                    botao.title = texto;
                    botao.addEventListener('click', () => { const entrada = buscar('#ps-' + campo); entrada.value = texto; atualizar(); entrada.focus(); });
                    bloco.append(botao);
                });
            });
        }
        buscar('#ps-mini-title').textContent = valor('titulo') || modo.dataset.title;
        buscar('#ps-mini-text').textContent = valor('texto') || modo.dataset.text;
        const mini = buscar('#ps-mini');
        const par = cores[fundo] || [valor('cor1'), fundo === 'solido' ? valor('cor1') : valor('cor2')];
        mini.style.background = `linear-gradient(135deg,${par[0]},${par[1]})`;
        const imagem = buscar('[name="pausa[imagem]"]').parentElement.querySelector('img');
        if (fundo === 'imagem' && !imagem.hidden && imagem.src) {
            const opacidade = Math.max(0, Math.min(95, Number(valor('sobreposicao')) || 0)) / 100;
            mini.style.backgroundImage = `linear-gradient(rgba(0,0,0,${opacidade}),rgba(0,0,0,${opacidade})),url(${JSON.stringify(imagem.src)})`;
            mini.style.backgroundSize = 'cover'; mini.style.backgroundPosition = 'center';
        }
        mini.style.color = valor('cor_texto'); mini.style.fontFamily = fontes[valor('fonte')];
        mini.style.setProperty('--mini-accent', valor('destaque'));
        const percentual = valor('fim') ? 35 : Math.max(0, Math.min(100, Number(valor('progresso')) || 0));
        const barra = buscar('#ps-mini-progress');
        barra.hidden = valor('indicador') === 'nenhum';
        barra.classList.toggle('is-circular', valor('indicador') === 'circular');
        barra.classList.toggle('is-spinner', valor('indicador') === 'spinner');
        barra.querySelector('i').style.width = percentual + '%'; mini.style.setProperty('--mini-progress', percentual + '%');
        const etapas = (valor('etapas') || modo.dataset.steps).split(/\r?\n/).map(s => s.trim()).filter(Boolean);
        const rotulo = buscar('#ps-mini-label'); rotulo.hidden = !buscar('[name="pausa[mensagens]"]').checked;
        rotulo.replaceChildren(...etapas.slice(0, 3).map(texto => { const linha = document.createElement('div'); linha.textContent = texto; return linha; }));
        const data = valor('fim');
        const contador = buscar('[name="pausa[contador]"]').checked;
        const mostrarPrevisao = buscar('[name="pausa[previsao]"]').checked;
        const dataFormatada = data ? data.slice(0, 10).split('-').reverse().join('/') : '';
        const previsao = buscar('#ps-mini-previsao'); previsao.hidden = !data || contador || !mostrarPrevisao;
        previsao.textContent = 'Previsão de retorno: ' + dataFormatada;
        const tempo = buscar('#ps-mini-contador'); tempo.hidden = !data || !contador; tempo.textContent = 'Contador regressivo ativo';
        const contato = buscar('#ps-mini-contato'); contato.hidden = !valor('contato') && !valor('whatsapp'); contato.textContent = [valor('contato') ? 'Contato por e-mail' : '', valor('whatsapp') ? 'WhatsApp' : ''].filter(Boolean).join(' · ');
        const rodape = buscar('#ps-mini-rodape'); rodape.hidden = !valor('rodape'); rodape.textContent = valor('rodape');
    };
    painel.addEventListener('input', atualizar); painel.addEventListener('change', atualizar);
    buscar('#ps-add-ip').addEventListener('click', evento => {
        const ip = evento.currentTarget.dataset.ip; const campo = buscar('#ps-ips');
        if (ip && !campo.value.split(/[\s,;]+/).includes(ip)) campo.value = [campo.value.trim(), ip].filter(Boolean).join('\n');
        campo.focus();
    });
    buscar('.ps-clear-date').addEventListener('click', () => { buscar('#ps-fim').value = ''; atualizar(); });
    todos('.ps-media').forEach(bloco => {
        const campo = bloco.querySelector('input'); const imagem = bloco.querySelector('img');
        bloco.querySelector('.ps-media-add').addEventListener('click', () => {
            if (!window.wp || !wp.media) return;
            const janela = wp.media({title:'Selecionar imagem', button:{text:'Usar imagem'}, library:{type:'image'}, multiple:false});
            janela.on('select', () => { const item = janela.state().get('selection').first().toJSON(); campo.value = item.id; imagem.src = item.sizes?.medium?.url || item.url; imagem.hidden = false; atualizar(); });
            janela.open();
        });
        bloco.querySelector('.ps-media-remove').addEventListener('click', () => { campo.value = '0'; imagem.removeAttribute('src'); imagem.hidden = true; atualizar(); });
    });
    atualizar();
})();
