=== Pausely ===
Contributors: danielmoreiradev
Tags: maintenance, coming soon, access control
Requires at least: 6.2
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Controle temporário de visibilidade do WordPress, com acesso por IP e publicação agendada.

== Description ==
Pausely permite restringir temporariamente a visibilidade do site durante manutenções, atualizações e construções.

Projeto: https://github.com/danielmoreiradev/pausely

== Installation ==
1. Em Plugins > Adicionar novo > Enviar plugin, selecione o ZIP e ative.
2. Abra Pausely no menu lateral. O site continua publicado até clicar em Salvar e ativar pausa.
3. Configure cenário, textos, aparência, prazo e IPs. Salve e abra a prévia completa.
4. Se houver cache de página, CDN ou proxy, desabilite o cache de HTML/API durante a pausa e limpe entradas antigas antes e depois da ativação. Teste o site de uma rede não autorizada (por exemplo, dados móveis) e de uma rede autorizada.
5. Para sair da pausa, use o botão do painel ou da barra superior. O login e o acesso de administradores autenticados não são bloqueados.

== Recursos ==
* Três cenários: manutenção, atualização e construção, com mensagens e ícones próprios.
* Sete paletas prontas, cor sólida, gradiente, imagem, logo, cores de destaque e texto, fontes locais.
* Contador, barra de progresso, círculo percentual, spinner e opção sem indicador.
* Progresso manual ou estimado pelo tempo entre ativação e encerramento, com mensagens editáveis. A estimativa não verifica o trabalho real.
* IPs IPv4 e IPv6 normalizados, detecção local e suporte a Cloudflare com validação da origem.
* Prévia, desligamento imediato e agendamento no fuso America/Sao_Paulo, sem alterar o fuso do WordPress.
* HTTP 503, Retry-After, noindex e cabeçalhos contra cache para a tela temporária.
* Restrição opcional de REST API, AJAX, admin-post e XML-RPC para visitantes não autorizados.

== Cuidados ==
* O plugin não altera arquivos do núcleo, .htaccess, tema ou wp-config.php. Não depende de Elementor, fontes externas ou bibliotecas externas no front-end. Desativar o plugin encerra a pausa; as configurações ficam salvas.
* WordPress, PHP e o banco de dados precisam estar funcionando. O modo nativo de atualização (.maintenance), falhas de PHP e cache anterior ao carregamento do WordPress podem impedir a exibição da tela.
* O prazo é verificado em cada requisição que chega ao WordPress, além de um evento WP-Cron. Com cache externo incorreto, não há garantia de publicação visível na hora exata.
* Não é uma solução de segurança para dados confidenciais. Arquivos estáticos, uploads e outros scripts fora do fluxo do WordPress continuam acessíveis. Para privacidade integral, use autenticação no servidor ou Cloudflare Access.
* IPs dinâmicos podem mudar; pessoas em uma rede compartilhada podem ter o mesmo IP. Em proxies diferentes da Cloudflare, configure o servidor para fornecer o IP real em REMOTE_ADDR e confirme antes de autorizar. Não são aceitos cabeçalhos X-Forwarded-For arbitrários. As redes Cloudflare incorporadas precisam acompanhar possíveis mudanças da lista oficial (https://www.cloudflare.com/ips/).
* Restringir APIs pode interromper webhooks, pagamentos, serviços externos e integrações. Avalie antes de ativar em lojas e sistemas integrados.
* Use 503 para períodos temporários. Para obras prolongadas em um site novo, planeje indexação e publicação separadamente; indisponibilidade longa pode afetar SEO.
* Teste em staging. Testes isolados com funções WordPress simuladas e Chromium foram realizados; não foi executada em uma instalação WordPress real. Não há certificação de compatibilidade universal, multisite ou de todos os plugins/caches.

== Changelog ==
= 1.1.1 =
* Nova identidade Pausely, autoria, licença e documentação. Nenhuma alteração funcional.

= 1.1.0 =
* Agendamento no mesmo dia e fuso de São Paulo.
* Previsão opcional sem horário, oculta quando há contador.
* WhatsApp, sugestões de texto por cenário e mensagens rotativas.
* Progresso temporal atualizado a cada minuto e ajustes no cabeçalho e rodapé.
