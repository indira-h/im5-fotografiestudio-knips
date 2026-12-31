<?php defined('ABSPATH') || exit; ?><!doctype html>
<html lang="de-CH">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f8f6f4">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#inhalt">Zum Inhalt</a>
<header class="wrap top">
    <?php if(has_custom_logo()): the_custom_logo(); else: ?>
        <a class="brand" href="<?=fi_url()?>"><?php bloginfo('name'); ?></a>
    <?php endif;?>
    <?php if(is_page(fi_page('look')) || is_page(fi_page('termin'))): ?>
        <div class="progress" aria-hidden="true"><span></span><span></span></div>
        <?php if(is_page(fi_page('termin'))):?>
            <button type="button" class="link close" aria-label="Zurück zur Buchung">Schliessen</button>
        <?php else:?><a href="<?=fi_url()?>" class="link close" aria-label="Look-Finder schliessen">Schliessen</a><?php endif;?>
    <?php endif;?>
    <button class="menu" aria-label="Menü" aria-expanded="false" aria-controls="nav"><span></span></button>
    <nav id="nav" aria-label="Hauptnavigation">
    <?php foreach(['portfolio','angebote','ich','look','termin'] as $key):
        $active=is_page(fi_page($key)) || ($key==='portfolio' && is_singular('fi_serie'));?>
        <a <?=$active?'aria-current="page"':''?> class="<?=$key==='termin'?'btn':''?>" href="<?=fi_url($key)?>"><?=esc_html(get_the_title(fi_page($key)))?></a>
    <?php endforeach; ?>
    </nav>
</header>
<main id="inhalt">
