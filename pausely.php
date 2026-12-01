<?php
/**
 * Plugin Name: Pausely
 * Plugin URI: https://github.com/danielmoreiradev/pausely
 * Description: Controle a visibilidade do site durante manutenções, atualizações e construções, com telas personalizáveis, acesso por IP e publicação agendada.
 * Version: 1.1.1
 * Author: Daniel Moreira
 * Author URI: https://github.com/danielmoreiradev/pausely
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-only
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: pausely
 */

if (!defined('ABSPATH')) { exit; }

final class Pausa_Site {
    const OPCAO = 'pausa_site_config';
    const EVENTO = 'pausa_site_encerrar';
    const VERSAO = '1.1.1';

    public static function iniciar() {
        add_action('plugins_loaded', [__CLASS__, 'proteger_cache'], 1);
        add_action('template_redirect', [__CLASS__, 'interceptar'], -100);
        add_filter('rest_authentication_errors', [__CLASS__, 'proteger_rest'], 999);
        add_action('admin_init', [__CLASS__, 'proteger_admin']);
        add_action('init', [__CLASS__, 'proteger_xmlrpc'], 1);
        add_action('admin_menu', [__CLASS__, 'menu']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'recursos_admin']);
        add_action('admin_post_pausa_site_salvar', [__CLASS__, 'salvar']);
        add_action('admin_post_pausa_site_desligar', [__CLASS__, 'desligar']);
        add_action('admin_post_pausa_site_previa', [__CLASS__, 'previa']);
        add_action('admin_bar_menu', [__CLASS__, 'barra_admin'], 90);
        add_action('admin_notices', [__CLASS__, 'aviso_admin']);
        add_action(self::EVENTO, [__CLASS__, 'encerrar']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [__CLASS__, 'links']);
    }

    public static function padroes() {
        return [
            'ativo' => false, 'modo' => 'manutencao', 'inicio' => 0, 'fim' => 0,
            'titulo' => '', 'texto' => '', 'rodape' => '', 'contato' => '', 'whatsapp' => '', 'marca' => '',
            'fundo' => 'aurora', 'cor1' => '#101b38', 'cor2' => '#233e65',
            'destaque' => '#99f6e4', 'cor_texto' => '#f8fafc', 'fonte' => 'sistema',
            'imagem' => 0, 'logo' => 0, 'sobreposicao' => 72,
            'indicador' => 'barra', 'progresso' => 35, 'contador' => true, 'previsao' => true, 'mensagens' => true,
            'etapas' => '', 'ips' => [], 'cloudflare' => true, 'bloquear_api' => true,
        ];
    }

    public static function config() {
        $dados = get_option(self::OPCAO, []);
        return array_replace(self::padroes(), is_array($dados) ? $dados : []);
    }

    public static function modos() {
        $modos = [
            'manutencao' => [
                'nome' => 'Manutenção',
                'titulos' => ['Voltamos em breve!', 'Estamos em manutenção.', 'Só mais um tempinho.'],
                'textos' => ['Estamos fazendo alguns ajustes no site. Daqui a pouco estaremos de volta. Obrigado pela paciência!', 'O site está temporariamente fora do ar para manutenção. Volte daqui a pouco!', 'Estamos aproveitando para colocar algumas coisas em ordem por aqui. Em breve o acesso será liberado.'],
                'rodapes' => ['Obrigado pela compreensão.', 'Até daqui a pouco!', 'Agradecemos a sua paciência.'],
                'listas' => [['Conferindo as configurações', 'Revisando o funcionamento do site', 'Fazendo os ajustes necessários', 'Verificando as páginas', 'Preparando o retorno do site'], ['Revisando os arquivos do site', 'Conferindo os componentes', 'Ajustando detalhes', 'Testando o acesso às páginas']],
            ],
            'atualizacao' => [
                'nome' => 'Atualização',
                'titulos' => ['Estamos atualizando o site.', 'Tem novidade a caminho!', 'Já estamos quase de volta.'],
                'textos' => ['Estamos atualizando algumas coisas por aqui. Em breve você poderá navegar normalmente.', 'Estamos instalando algumas melhorias no site. Obrigado por esperar!', 'O acesso está temporariamente pausado enquanto fazemos uma atualização. Volte em breve.'],
                'rodapes' => ['Obrigado pela paciência.', 'Até já!', 'Nos vemos em breve.'],
                'listas' => [['Preparando a atualização', 'Revisando os componentes', 'Aplicando ajustes', 'Conferindo a compatibilidade', 'Testando o site'], ['Conferindo os arquivos', 'Atualizando recursos do site', 'Revisando as páginas', 'Preparando o retorno']],
            ],
            'construcao' => [
                'nome' => 'Em construção',
                'titulos' => ['Nosso site está em construção.', 'Em breve, estaremos por aqui!', 'Estamos preparando nosso novo site.'],
                'textos' => ['Estamos trabalhando no nosso site. Assim que estiver pronto, você poderá conferir tudo por aqui.', 'Ainda estamos preparando algumas páginas e acertando os detalhes. Volte em breve!', 'Estamos montando nosso espaço na internet. Logo você poderá navegar por aqui.'],
                'rodapes' => ['Nos vemos em breve!', 'Obrigado pela visita.', 'Até o lançamento!'],
                'listas' => [['Preparando a estrutura do site', 'Montando as páginas', 'Organizando o conteúdo', 'Ajustando o visual', 'Revisando a navegação'], ['Configurando o site', 'Trabalhando nas páginas', 'Ajustando a versão para celular', 'Conferindo os detalhes']],
            ],
        ];
        foreach ($modos as &$modo) {
            $modo['titulo'] = $modo['titulos'][0];
            $modo['texto'] = $modo['textos'][0];
            $modo['etapas'] = $modo['listas'][0];
        }
        unset($modo);
        return $modos;
    }

    public static function fuso() {
        return new DateTimeZone('America/Sao_Paulo');
    }

    public static function formatar_data($formato, $timestamp) {
        return wp_date($formato, (int) $timestamp, self::fuso());
    }

    public static function progresso($inicio, $fim, $agora, $manual) {
        if ($inicio <= 0 || $fim <= $inicio) { return (float) $manual; }
        if ($agora >= $fim) { return 100.0; }
        $minutos = max(0, floor(($agora - $inicio) / 60));
        return min(100, $minutos * 60 / ($fim - $inicio) * 100);
    }

    public static function fundos() {
        return ['aurora' => ['Aurora', '#101b38', '#234864'], 'oceano' => ['Oceano', '#082f49', '#155e75'], 'violeta' => ['Violeta', '#24143f', '#55338e'], 'floresta' => ['Floresta', '#082e28', '#17674f'], 'solar' => ['Solar', '#482323', '#92400e'], 'noite' => ['Noite', '#111827', '#111827'], 'claro' => ['Neve', '#f1f5f9', '#f1f5f9'], 'solido' => ['Cor sólida', '', ''], 'gradiente' => ['Gradiente personalizado', '', ''], 'imagem' => ['Imagem de fundo', '', '']];
    }

    public static function ativo($c = null, $agora = null) {
        $c = $c ?? self::config();
        $agora = $agora ?? time();
        return !empty($c['ativo']) && (empty($c['fim']) || (int) $c['fim'] > $agora);
    }

    public static function normalizar_ip($ip) {
        if (!is_string($ip) || !filter_var(trim($ip), FILTER_VALIDATE_IP)) { return ''; }
        $bin = inet_pton(trim($ip));
        if (strlen($bin) === 16 && substr($bin, 0, 12) === str_repeat("\0", 10) . "\xff\xff") { $bin = substr($bin, 12); }
        return inet_ntop($bin);
    }

    private static function pertence_rede($ip, $rede) {
        [$base, $bits] = explode('/', $rede, 2);
        $a = inet_pton($ip); $b = inet_pton($base); $bits = (int) $bits;
        if ($a === false || $b === false || strlen($a) !== strlen($b)) { return false; }
        $bytes = intdiv($bits, 8); $resto = $bits % 8;
        if (substr($a, 0, $bytes) !== substr($b, 0, $bytes)) { return false; }
        return !$resto || ((ord($a[$bytes]) ^ ord($b[$bytes])) & (255 << (8 - $resto))) === 0;
    }

    public static function ip_atual($c = null) {
        $c = $c ?? self::config();
        $ip = self::normalizar_ip($_SERVER['REMOTE_ADDR'] ?? '');
        if (!$ip) { return ''; }
        $visitante = self::normalizar_ip($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
        
        // Aceita o cabeçalho somente de uma rede Cloudflare conhecida.
        $redes = ['173.245.48.0/20','103.21.244.0/22','103.22.200.0/22','103.31.4.0/22','141.101.64.0/18','108.162.192.0/18','190.93.240.0/20','188.114.96.0/20','197.234.240.0/22','198.41.128.0/17','162.158.0.0/15','104.16.0.0/13','104.24.0.0/14','172.64.0.0/13','131.0.72.0/22','2400:cb00::/32','2606:4700::/32','2803:f800::/32','2405:b500::/32','2405:8100::/32','2a06:98c0::/29','2c0f:f248::/32'];
        foreach ($redes as $rede) { if (self::pertence_rede($ip, $rede)) { return !empty($c['cloudflare']) ? $visitante : ''; } }
        return $ip;
    }

    public static function permitido($c) {
        if (current_user_can('manage_options')) { return true; }
        $ip = self::ip_atual($c);
        return $ip !== '' && in_array($ip, (array) $c['ips'], true);
    }

    public static function proteger_cache() {
        if (self::ativo() && !defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
    }

    public static function sem_cache() {
        nocache_headers();
        if (!headers_sent()) { header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0', true); }
    }

    public static function interceptar() {
        $c = self::config();
        if (!self::ativo($c)) { return; }
        self::sem_cache();
        if (self::permitido($c)) { return; }
        self::exibir($c, false);
    }

    public static function proteger_rest($resultado) {
        $c = self::config();
        if (self::ativo($c)) {
            self::sem_cache();
            if ($c['bloquear_api'] && !self::permitido($c)) { return new WP_Error('pausa_site_indisponivel', 'Site temporariamente indisponível.', ['status' => 503]); }
        }
        return $resultado;
    }

    public static function proteger_admin() {
        $c = self::config();
        if (!self::ativo($c) || self::permitido($c) || !$c['bloquear_api']) { return; }
        if (wp_doing_ajax() || ($GLOBALS['pagenow'] ?? '') === 'admin-post.php') {
            self::sem_cache();
            wp_die('Site temporariamente indisponível.', 'Indisponível', ['response' => 503]);
        }
    }

    public static function proteger_xmlrpc() {
        if (!defined('XMLRPC_REQUEST') || !XMLRPC_REQUEST) { return; }
        $c = self::config();
        if (self::ativo($c) && $c['bloquear_api'] && !self::permitido($c)) {
            self::sem_cache();
            status_header(503);
            exit('Site temporariamente indisponível.');
        }
    }

    public static function exibir($c, $previa) {
        self::sem_cache();
        if (!$previa) {
            status_header(503);
            header('Retry-After: ' . (!empty($c['fim']) ? max(60, min(86400, (int) $c['fim'] - time())) : 3600));
        }
        header('X-Robots-Tag: noindex, nofollow', true);
        header('Content-Type: text/html; charset=UTF-8', true);
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'HEAD') { exit; }
        require __DIR__ . '/tela.php';
        exit;
    }

    public static function menu() {
        add_menu_page('Pausely', 'Pausely', 'manage_options', 'pausa-site', [__CLASS__, 'painel'], 'dashicons-shield-alt', 81);
    }

    public static function recursos_admin($hook) {
        if ($hook !== 'toplevel_page_pausa-site') { return; }
        wp_enqueue_media();
        wp_enqueue_style('pausa-site-admin', plugins_url('assets/admin.css', __FILE__), [], self::VERSAO);
        wp_enqueue_script('pausa-site-admin', plugins_url('assets/admin.js', __FILE__), ['jquery'], self::VERSAO, true);
    }

    public static function painel() {
        if (!current_user_can('manage_options')) { return; }
        $c = self::config();
        require __DIR__ . '/painel.php';
    }

    private static function autorizar($acao) {
        if (!current_user_can('manage_options')) { wp_die('Acesso negado.', '', ['response' => 403]); }
        check_admin_referer($acao);
    }

    public static function ler_data($valor) {
        if ($valor === '') { return 0; }
        $data = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $valor, self::fuso());
        if (!$data || $data->format('Y-m-d\TH:i') !== $valor) { return false; }
        return $data->getTimestamp();
    }

    private static function texto($dados, $chave, $multilinha = false) {
        $v = $dados[$chave] ?? '';
        if (!is_string($v)) { return ''; }
        return $multilinha ? sanitize_textarea_field($v) : sanitize_text_field($v);
    }

    private static function inteiro($v, $min, $max, $padrao) {
        return is_scalar($v) && is_numeric($v) ? max($min, min($max, (int) $v)) : $padrao;
    }

    public static function sanitizar($dados, $antigo) {
        $c = self::padroes();
        foreach (['modo' => array_keys(self::modos()), 'fundo' => array_keys(self::fundos()), 'fonte' => ['sistema','sans','serif','mono'], 'indicador' => ['barra','circular','spinner','nenhum']] as $chave => $opcoes) {
            $v = $dados[$chave] ?? ''; if (in_array($v, $opcoes, true)) { $c[$chave] = $v; }
        }
        foreach (['titulo','rodape','marca'] as $chave) { $c[$chave] = self::texto($dados, $chave); }
        foreach (['texto','etapas'] as $chave) { $c[$chave] = self::texto($dados, $chave, true); }
        $c['contato'] = sanitize_email(self::texto($dados, 'contato'));
        $whatsapp = self::texto($dados, 'whatsapp');
        $numero = preg_replace('/[^0-9]/', '', $whatsapp);
        if ($whatsapp !== '' && (!preg_match('/^\+?[0-9\s().-]+$/', $whatsapp) || !preg_match('/^[1-9][0-9]{7,14}$/', $numero))) {
            return new WP_Error('whatsapp', 'Informe o WhatsApp com código do país e DDD. Exemplo: +55 71 99999-9999.');
        }
        $c['whatsapp'] = $numero;
        foreach (['cor1','cor2','destaque','cor_texto'] as $chave) { $c[$chave] = sanitize_hex_color(self::texto($dados, $chave)) ?: $c[$chave]; }
        foreach (['imagem','logo'] as $chave) {
            $id = is_scalar($dados[$chave] ?? null) ? absint($dados[$chave]) : 0;
            $c[$chave] = $id && wp_attachment_is_image($id) ? $id : 0;
        }
        $c['sobreposicao'] = self::inteiro($dados['sobreposicao'] ?? null, 0, 95, 72);
        $c['progresso'] = self::inteiro($dados['progresso'] ?? null, 0, 100, 35);
        foreach (['contador','previsao','mensagens','cloudflare','bloquear_api'] as $chave) { $c[$chave] = ($dados[$chave] ?? '') === '1'; }
        $invalidos = [];
        $lista = preg_split('/[\s,;]+/', self::texto($dados, 'ips', true), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($lista as $entrada) {
            $ip = self::normalizar_ip($entrada);
            if (!$ip) { $invalidos[] = $entrada; } else { $c['ips'][] = $ip; }
        }
        $c['ips'] = array_values(array_unique($c['ips']));
        if ($invalidos) { return new WP_Error('ip', 'IP inválido: ' . implode(', ', array_slice($invalidos, 0, 5))); }
        $c['fim'] = self::ler_data(self::texto($dados, 'fim'));
        if ($c['fim'] === false) { return new WP_Error('data', 'Data de encerramento inválida.'); }
        if ($c['fim'] && $c['fim'] <= time()) { return new WP_Error('data', 'Escolha um horário futuro no fuso de São Paulo. Pode ser no mesmo dia.'); }
        $c['ativo'] = self::ativo($antigo);
        $c['inicio'] = $c['ativo'] ? (int) $antigo['inicio'] : 0;
        return $c;
    }

    public static function salvar() {
        self::autorizar('pausa_site_salvar');
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { wp_die('Método inválido.', '', ['response' => 405]); }
        $dados = isset($_POST['pausa']) && is_array($_POST['pausa']) ? wp_unslash($_POST['pausa']) : [];
        $c = self::sanitizar($dados, self::config());
        if (is_wp_error($c)) { self::voltar($c->get_error_message(), true); }
        $intencao = isset($_POST['intencao']) && is_string($_POST['intencao']) ? sanitize_key(wp_unslash($_POST['intencao'])) : 'salvar';
        if ($intencao === 'ativar') { if (!$c['ativo']) { $c['inicio'] = time(); } $c['ativo'] = true; }
        if ($intencao === 'desativar') { $c['ativo'] = false; }
        if ($c['ativo'] && $c['fim'] && $c['fim'] <= time()) { self::voltar('Escolha uma data futura ou deixe o encerramento vazio.', true); }
        update_option(self::OPCAO, $c, false);
        $cron = self::agendar($c);
        self::voltar($cron ? 'Configurações salvas.' : 'Configurações salvas. WP-Cron indisponível; o encerramento ainda será verificado a cada acesso.');
    }

    private static function agendar($c) {
        wp_clear_scheduled_hook(self::EVENTO);
        return !self::ativo($c) || !$c['fim'] || (bool) wp_schedule_single_event((int) $c['fim'], self::EVENTO);
    }

    public static function encerrar() {
        $c = self::config();
        if ($c['ativo'] && $c['fim'] && (int) $c['fim'] <= time()) { $c['ativo'] = false; update_option(self::OPCAO, $c, false); }
    }

    public static function desligar() {
        self::autorizar('pausa_site_desligar');
        $c = self::config(); $c['ativo'] = false;
        update_option(self::OPCAO, $c, false);
        wp_clear_scheduled_hook(self::EVENTO);
        self::voltar('Site publicado novamente. Limpe o cache externo, se houver.');
    }

    public static function previa() {
        self::autorizar('pausa_site_previa');
        $c = self::config();
        if (!self::ativo($c)) { $c['inicio'] = time(); if ($c['fim'] <= $c['inicio']) { $c['fim'] = 0; } }
        self::exibir($c, true);
    }

    private static function voltar($mensagem, $erro = false) {
        set_transient('pausa_site_aviso_' . get_current_user_id(), ['mensagem' => $mensagem, 'erro' => $erro], 60);
        wp_safe_redirect(admin_url('admin.php?page=pausa-site')); exit;
    }

    public static function aviso_admin() {
        if (!current_user_can('manage_options') || ($_GET['page'] ?? '') !== 'pausa-site') { return; }
        $aviso = get_transient('pausa_site_aviso_' . get_current_user_id());
        if (!$aviso) { return; }
        delete_transient('pausa_site_aviso_' . get_current_user_id());
        printf('<div class="notice notice-%s is-dismissible"><p>%s</p></div>', $aviso['erro'] ? 'error' : 'success', esc_html($aviso['mensagem']));
    }

    public static function barra_admin($barra) {
        if (!current_user_can('manage_options')) { return; }
        $ativo = self::ativo();
        $barra->add_node(['id' => 'pausa-site', 'title' => $ativo ? '🟠 Pausa ativa' : '🟢 Site no ar', 'href' => admin_url('admin.php?page=pausa-site')]);
        if ($ativo) {
            $barra->add_node(['id' => 'pausa-site-desligar', 'parent' => 'pausa-site', 'title' => 'Desativar e publicar site', 'href' => wp_nonce_url(admin_url('admin-post.php?action=pausa_site_desligar'), 'pausa_site_desligar')]);
        }
        $barra->add_node(['id' => 'pausa-site-previa', 'parent' => 'pausa-site', 'title' => 'Visualizar tela', 'href' => wp_nonce_url(admin_url('admin-post.php?action=pausa_site_previa'), 'pausa_site_previa'), 'meta' => ['target' => '_blank', 'rel' => 'noopener']]);
    }

    public static function links($links) {
        array_unshift($links, '<a href="' . esc_url(admin_url('admin.php?page=pausa-site')) . '">Configurar</a>'); return $links;
    }

    public static function desativar_plugin() {
        $c = self::config(); $c['ativo'] = false;
        update_option(self::OPCAO, $c, false); wp_clear_scheduled_hook(self::EVENTO);
    }
}
Pausa_Site::iniciar();
register_deactivation_hook(__FILE__, ['Pausa_Site', 'desativar_plugin']);
