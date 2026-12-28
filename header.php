<?php defined('ABSPATH') || exit; ?><!doctype html>
<html lang="de-CH">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#inhalt">Zum Inhalt</a>
<header class="wrap top">
<?php if(has_custom_logo()):the_custom_logo();else: ?><a class="brand" href="<?=fi_url()?>"><?php bloginfo('name'); ?></a><?php endif;?>
<button class="menu" aria-expanded="false" aria-controls="nav">Menü <span></span></button>
<nav id="nav" aria-label="Hauptnavigation">
<?php foreach(['portfolio','angebote','ich','look','termin'] as $key): ?>
<a <?=is_page(fi_page($key))?'aria-current="page"':''?> class="<?=$key==='termin'?'btn':''?>" href="<?=fi_url($key)?>"><?=esc_html(get_the_title(fi_page($key)))?></a>
<?php endforeach; ?>
</nav></header><main id="inhalt">
