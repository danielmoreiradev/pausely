(() => {
    'use strict';
    const dados = JSON.parse(document.getElementById('ps-dados').textContent);
    const inicioLocal = performance.now();
    const elemento = id => document.getElementById(id);
    const lista = elemento('ps-etapas');
    let indice = 0;
    const rotacionar = () => {
        if (!lista || dados.etapas.length < 2) return;
        indice = (indice + 1) % dados.etapas.length;
        const linhas = Array.from(lista.children);
        linhas.forEach((linha, i) => {
            linha.lastElementChild.textContent = dados.etapas[(indice + i) % dados.etapas.length];
        });
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && lista.animate) {
            lista.animate([{opacity: .45}, {opacity: 1}], {duration: 350});
        }
    };
    const atualizar = () => {
        const agora = dados.agora + (performance.now() - inicioLocal) / 1000;
        const restante = Math.max(0, Math.ceil(dados.fim - agora));
        const automatico = dados.inicio > 0 && dados.fim > dados.inicio;
        const percentual = automatico ? (agora >= dados.fim ? 100 : Math.min(100, Math.max(0, Math.floor((agora - dados.inicio) / 60) * 60 / (dados.fim - dados.inicio) * 100))) : dados.manual;
        const inteiro = Math.floor(percentual);
        const valores = {dias: Math.floor(restante / 86400), horas: Math.floor(restante / 3600) % 24, minutos: Math.floor(restante / 60) % 60, segundos: restante % 60};
        Object.entries(valores).forEach(([chave, valor]) => { const el = elemento('ps-' + chave); if (el) el.textContent = chave === 'dias' ? valor : String(valor).padStart(2, '0'); });
        document.documentElement.style.setProperty('--progresso', percentual + '%');
        const numero = elemento('ps-percentual'); if (numero) numero.textContent = inteiro + '%';
        const trilha = elemento('ps-track'); if (trilha) trilha.setAttribute('aria-valuenow', inteiro);
        return !(dados.fim && restante === 0);
    };
    const terminar = () => {
        if (lista) {
            Array.from(lista.children).slice(1).forEach(linha => linha.remove());
            if (lista.firstElementChild) lista.firstElementChild.lastElementChild.textContent = 'Prazo de retorno atingido.';
        }
        if (!dados.previa) setTimeout(() => location.reload(), 1200);
    };
    if (!atualizar()) { terminar(); return; }
    const mensagens = lista && dados.etapas.length > 1 ? setInterval(rotacionar, 4000) : null;
    if (dados.fim) {
        const intervalo = setInterval(() => {
            if (!atualizar()) { clearInterval(intervalo); clearInterval(mensagens); terminar(); }
        }, 1000);
    }
})();
