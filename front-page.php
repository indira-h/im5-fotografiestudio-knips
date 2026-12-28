<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/module.php';
get_header();
$start=get_post(fi_page('start')); ?>
<div class="wrap">
<?=fi_image($start,'','hero',true,'licht')?>
<div class="intro split"><h1><?=esc_html(get_theme_mod('fi_headline')?:'Bilder, in denen du dich wiedererkennst.')?></h1>
<div><?=apply_filters('the_content',$start->post_content)?>
<div class="actions"><a class="btn" href="<?=fi_url('termin')?>">Termin buchen</a><a class="link" href="<?=fi_url('look')?>">Look finden</a></div></div></div>
</div>
<section class="wash"><div class="wrap">
<h2 class="large">Welche Welt passt zu dir?</h2>
<p>Wähle, was dich anzieht. Zwei Schritte später kennst du deinen Look und kannst ihn direkt buchen.</p>
<?php fi_worlds(true);?></div></section>
<section class="wrap block"><div class="apart"><h2>Portfolio</h2><a class="link" href="<?=fi_url('portfolio')?>">Alle Serien ansehen</a></div>
<?php fi_gallery(true);?></section>
<section class="wrap"><h2>Angebote</h2><?php fi_offers(true);?></section>
<?php fi_cta();get_footer();
