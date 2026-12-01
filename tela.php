<?php
if (!defined('ABSPATH')) { exit; }
$modos = self::modos(); $modo = $modos[$c['modo']] ?? $modos['manutencao'];
$fundos = self::fundos(); $fundo = $fundos[$c['fundo']] ?? $fundos['aurora'];
$cor1 = $fundo[1] ?: (sanitize_hex_color($c['cor1']) ?: '#101b38');
$cor2 = $fundo[2] ?: (sanitize_hex_color($c['cor2']) ?: '#233e65');
if ($c['fundo'] === 'solido') { $cor2 = $cor1; }
$destaque = sanitize_hex_color($c['destaque']) ?: '#99f6e4';
$cor_texto = sanitize_hex_color($c['cor_texto']) ?: '#f8fafc';
$marca = $c['marca'] ?: get_bloginfo('name');
$titulo = $c['titulo'] ?: $modo['titulo']; $texto = $c['texto'] ?: $modo['texto'];
$logo = $c['logo'] ? wp_get_attachment_image_url((int) $c['logo'], 'medium') : '';
$imagem = $c['fundo'] === 'imagem' && $c['imagem'] ? wp_get_attachment_image_url((int) $c['imagem'], 'full') : '';
$etapas = array_values(array_filter(array_map('trim', preg_split('/\R/', $c['etapas'])), 'strlen')) ?: $modo['etapas'];
$agora = time(); $inicio = (int) $c['inicio']; $fim = (int) $c['fim'];
$automatico = $inicio > 0 && $fim > $inicio;
$progresso = self::progresso($inicio, $fim, $agora, $c['progresso']);
$percentual = (int) floor($progresso);
$mostrar_contador = $c['contador'] && $fim > $agora;
$mostrar_previsao = $c['previsao'] && !$mostrar_contador && $fim > $agora;
$mensagens_iniciais = array_slice($etapas, 0, 3);
$fontes = ['sistema'=>'system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif','sans'=>'Arial,Helvetica,sans-serif','serif'=>'Georgia,serif','mono'=>'ui-monospace,Consolas,monospace'];
$fonte = $fontes[$c['fonte']] ?? $fontes['sistema'];
$opacidade = max(0, min(95, (int) $c['sobreposicao'])) / 100;
?>
<!doctype html><html <?php language_attributes(); ?>><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="<?php echo esc_attr($cor1); ?>"><title><?php echo esc_html($titulo . ' | ' . $marca); ?></title><style>
<?php readfile(__DIR__ . '/assets/tela.css'); ?>
:root{--fundo1:<?php echo $cor1; ?>;--fundo2:<?php echo $cor2; ?>;--destaque:<?php echo $destaque; ?>;--texto:<?php echo $cor_texto; ?>;--fonte:<?php echo $fonte; ?>;--opacidade:<?php echo $opacidade; ?>;--progresso:<?php echo esc_attr(number_format($progresso, 5, '.', '')); ?>%;}
</style></head><body>
<?php if ($imagem) { ?><div class="ps-bg" aria-hidden="true"><img src="<?php echo esc_url($imagem); ?>" alt=""><div></div></div><?php } ?>
<div class="ps-shell"><header class="ps-header"><div class="ps-brand"><?php if ($logo) { ?><img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($marca); ?>"><?php } else { ?><span><?php echo esc_html($marca); ?></span><?php } ?></div><span class="ps-header-status"><i></i> <?php echo esc_html($modo['nome']); ?></span></header>
<main class="ps-main"><div class="ps-orbit" aria-hidden="true"><span></span><span></span><span></span><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php if ($c['modo'] === 'atualizacao') { ?><path d="M36 18a13 13 0 0 0-22-5l-4 5m0-8v8h8m-6 12a13 13 0 0 0 22 5l4-5m0 8v-8h-8"/><?php } elseif ($c['modo'] === 'construcao') { ?><path d="M8 37h32M13 31h22l-5-18H18l-5 18Zm4-9h14M24 8v5"/><?php } else { ?><path d="M30 10a10 10 0 0 0-13 13L8 32a5 5 0 0 0 7 7l9-9a10 10 0 0 0 13-13l-7 7-6-6 6-8Z"/><?php } ?></svg></div>
<h1><?php echo esc_html($titulo); ?></h1><p class="ps-description"><?php echo nl2br(esc_html($texto)); ?></p>
<?php if ($mostrar_contador) { $restante = max(0, $fim - $agora); ?><div class="ps-countdown" aria-label="Tempo restante"><div><strong id="ps-dias"><?php echo (int) floor($restante / 86400); ?></strong><small>Dias</small></div><div><strong id="ps-horas"><?php echo esc_html(sprintf('%02d', floor($restante / 3600) % 24)); ?></strong><small>Horas</small></div><div><strong id="ps-minutos"><?php echo esc_html(sprintf('%02d', floor($restante / 60) % 60)); ?></strong><small>Minutos</small></div><div><strong id="ps-segundos"><?php echo esc_html(sprintf('%02d', $restante % 60)); ?></strong><small>Segundos</small></div></div><?php } ?>
<?php if ($c['indicador'] !== 'nenhum' || $c['mensagens']) { ?><div class="ps-progress-card">
<?php if ($c['indicador'] === 'barra') { ?><div class="ps-progress-top"><span><?php echo $automatico ? 'Progresso estimado' : 'Progresso informado'; ?></span><strong id="ps-percentual"><?php echo $percentual; ?>%</strong></div><div class="ps-track" id="ps-track" role="progressbar" aria-label="Progresso" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $percentual; ?>"><i></i></div><?php } elseif ($c['indicador'] === 'circular') { ?><div class="ps-ring" id="ps-track" role="progressbar" aria-label="Progresso" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $percentual; ?>"><div><strong id="ps-percentual"><?php echo $percentual; ?>%</strong><small><?php echo $automatico ? 'Estimado' : 'Informado'; ?></small></div></div><?php } elseif ($c['indicador'] === 'spinner') { ?><div class="ps-spinner" role="img" aria-label="Trabalho em andamento"></div><?php } ?>
<?php if ($c['mensagens']) { ?><div class="ps-steps" id="ps-etapas" aria-label="Mensagens de andamento"><?php foreach ($mensagens_iniciais as $mensagem) { ?><div class="ps-step"><span aria-hidden="true"></span><span><?php echo esc_html($mensagem); ?></span></div><?php } ?></div><?php } ?>
</div><?php } ?>
<?php if ($mostrar_previsao) { ?><p class="ps-forecast">Previsão de retorno: <strong><?php echo esc_html(self::formatar_data('d/m/Y', $fim)); ?></strong></p><?php } ?>
<?php if ($c['contato'] || $c['whatsapp']) { ?><div class="ps-contacts">
<?php if ($c['contato']) { ?><a class="ps-contact" href="<?php echo esc_url('mailto:' . $c['contato']); ?>">Contato por e-mail <span aria-hidden="true">↗</span></a><?php } ?>
<?php if ($c['whatsapp']) { ?><a class="ps-contact" href="<?php echo esc_url('https://wa.me/' . $c['whatsapp']); ?>" target="_blank" rel="noopener noreferrer">WhatsApp <span aria-hidden="true">↗</span></a><?php } ?>
</div><?php } ?></main>
<?php if ($c['rodape'] !== '') { ?><footer class="ps-footer"><span><?php echo esc_html($c['rodape']); ?></span></footer><?php } ?></div>
<script id="ps-dados" type="application/json"><?php echo wp_json_encode(['agora'=>$agora,'inicio'=>$inicio,'fim'=>$fim,'manual'=>(int) $c['progresso'],'etapas'=>$etapas,'previa'=>$previa], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script><script><?php readfile(__DIR__ . '/assets/tela.js'); ?></script></body></html>
