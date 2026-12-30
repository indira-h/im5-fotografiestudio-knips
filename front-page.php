<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/module.php';
get_header();
$start=get_post(fi_page('start'));
$headline=get_theme_mod('fi_headline');
// Auch bestehende Installationen erhalten den neuen Standardtext. Individuelle Texte bleiben erhalten.
$copy=$start->post_content;
if(trim($copy)==='Porträts mit Zeit, Ruhe und einem Look, der zu dir passt.'){
    $copy='Nicht perfekt, sondern echt.<br>So fotografiere ich dich.';
}
?>
<div class="wrap">
    <?=has_post_thumbnail($start)?fi_image($start,'','hero',true):fi_photo('titel','hero',true)?>
    <div class="intro">
        <h1><?=$headline?esc_html($headline):'Ja,<br>das bin ich.'?></h1>
        <div>
            <?=apply_filters('the_content',$copy)?>
            <div class="actions">
                <a class="btn" href="<?=fi_url('termin')?>">Termin buchen</a>
                <a class="link" href="<?=fi_url('look')?>">Look finden</a>
            </div>
        </div>
    </div>
</div>
<section class="wash explore"><div class="wrap">
    <h2>Welche Seite von dir willst du zeigen?</h2>
    <p>Such dir aus, was dich anspricht und sich nach dir anfühlt. Oder probier etwas, das du noch nie probiert hast.</p>
    <?php fi_worlds(true);?>
</div></section>
<section class="wrap block">
    <div class="apart"><h2>Portfolio</h2><a class="link" href="<?=fi_url('portfolio')?>">Alle Serien ansehen</a></div>
    <?php fi_gallery(true);?>
</section>
<section class="wrap"><h2>Angebote</h2><?php fi_offers(true);?></section>
<?php fi_cta();get_footer();?>
