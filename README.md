<div align="center">

# Pausely

**Manutenção, atualização e controle de acesso para WordPress.**

[![WordPress](https://img.shields.io/badge/WordPress-6.2%2B-21759B?style=flat-square&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Licença](https://img.shields.io/badge/Licen%C3%A7a-GPL--2.0-398344?style=flat-square)](LICENSE)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-1.1.1-2563eb?style=flat-square)

</div>

Plugin WordPress para controlar a visibilidade do site durante manutenções, atualizações e construções.

## Demonstração

### Tela pública

Exemplo de tela de atualização, com gradiente, indicador de progresso, mensagens de andamento e opções de contato.

<p align="center">
  <img src="docs/imagens/tela-publica.webp" alt="Tela de atualização do Pausely" width="800">
</p>

### Painel administrativo

Configuração de cenário, conteúdo, sugestões de texto e prévia visual.

<p align="center">
  <img src="docs/imagens/painel.webp" alt="Painel de configuração do plugin" width="618">
</p>

*Capturas da versão anterior à mudança de identidade visual; os recursos ilustrados foram preservados no Pausely.*

## Recursos

- Telas responsivas personalizáveis, com logotipo, cores, gradientes e imagem de fundo.
- Acesso por IP (IPv4 e IPv6), identificação automática e suporte à Cloudflare.
- Contador regressivo, indicadores de progresso e mensagens rotativas.
- Publicação automática agendada no fuso de São Paulo.
- Contato por e-mail ou WhatsApp, sugestões de textos e pré-visualização.
- Ativação e desativação pelo painel ou pela barra superior do WordPress.
- Resposta HTTP 503 e cabeçalhos contra cache para a tela temporária.

## Requisitos

- WordPress 6.2 ou superior.
- PHP 7.4 ou superior.

## Instalação

1. Baixe o código do repositório em ZIP e extraia-o.
2. Renomeie a pasta extraída para `pausely` e compacte-a em ZIP, ou copie a pasta para `wp-content/plugins/`.
3. No WordPress, instale e ative o plugin.
4. Acesse **Pausely** no menu lateral, configure a tela e ative a pausa quando necessário.

Se você utiliza a versão anterior, Pausa Site, desative-a antes de instalar Pausely. As chaves internas de configuração foram mantidas para preservar os dados salvos. Não mantenha as duas versões ativas simultaneamente.

## Observações

O plugin não substitui autenticação no servidor. Arquivos estáticos, caches externos e requisições que não chegam ao WordPress podem permanecer acessíveis. Revise o cache da hospedagem e da CDN e teste em um ambiente de homologação antes de usar em produção. O progresso temporal é uma estimativa, não uma medição das tarefas realizadas.

## Versão

1.1.1 — alteração de identidade e documentação, sem mudanças na lógica do plugin.

## Autor e licença

Desenvolvido por Daniel Moreira.

Licenciado sob a [GNU General Public License v2.0](LICENSE) (GPL-2.0-only).

[Repositório](https://github.com/danielmoreiradev/pausely) · [Problemas e sugestões](https://github.com/danielmoreiradev/pausely/issues)
