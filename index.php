<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/module.php';
get_header();
$key=array_search(get_queried_object_id(),get_option('fi_pages',[]),true);
?>
<div class="wrap inner">
<?php if(is_404()||!is_singular()):?>
<h1>Seite nicht gefunden</h1><a class="link" href="<?=fi_url()?>">Zur Startseite</a>
<?php elseif(is_singular('fi_serie')):the_post();?>
<a class="link" href="<?=fi_url('portfolio')?>">Alle Serien</a>
<div class="split title"><h1><?php the_title();?></h1><div><?=esc_html(implode(' · ',wp_get_post_terms(get_the_ID(),'fi_genre',['fields'=>'names'])))?></div></div>
<?=fi_image(get_post(),'','cover',true)?>
<div class="prose"><?php the_content();?></div>
<?php if(!has_post_thumbnail() && !has_block('gallery') && !has_block('image')):?>
<div class="pair"><?php foreach(array_filter(explode(',',get_post_meta(get_the_ID(),'_fi_examples',true))) as $img)echo fi_image($img);?></div>
<?php endif;fi_cta();?>
<?php elseif($key==='look'):fi_look();
elseif($key==='termin'):fi_booking();
elseif($key==='start'):?><a class="btn" href="<?=fi_url()?>">Zur Startseite</a>
<?php else:the_post();?>
<h1><?php the_title();?></h1>
<?php if($key==='ich'): ?>
<div class="split bio"><div><?=fi_image(get_post(),'','',true,'detail')?></div><div><?php the_content();fi_contact();?></div></div>
<h2>So läuft dein Shooting ab</h2>
<div class="steps">
<div><h3>01 · Kennenlernen</h3><p>Du erzählst mir, was dir gefällt. Wenn du magst, starten wir mit deinem Moodboard aus dem Look-Finder.</p></div>
<div><h3>02 · Fotografieren</h3><p>Wir testen Licht und Bewegung. Ich zeige dir, wohin mit den Händen und wann ein kleiner Schritt den Unterschied macht.</p></div>
<div><h3>03 · Auswählen</h3><p>Nach dem Shooting schauen wir, welche Bilder zu dir passen. Deine Auswahl bearbeite ich in Ruhe.</p></div></div>
<h2>Häufige Fragen</h2>
<details><summary>Muss ich vor der Kamera Erfahrung haben?</summary><p>Nein. Ich begleite dich von der ersten Bewegung bis zum letzten Bild.</p></details>
<details><summary>Was ziehe ich an?</summary><p>Bring etwas mit, in dem du dich wohlfühlst. Farben und Styling stimmen wir vorab zusammen ab.</p></details>
<details><summary>Kann ich eigene Ideen einbringen?</summary><p>Sehr gerne. Schreib sie ins Nachrichtenfeld oder bring ein paar Bilder als Inspiration mit.</p></details>
<?php fi_cta();else:?>
<div class="prose"><?php the_content();?></div>
<?php if($key==='portfolio')fi_gallery();
elseif($key==='angebote'){fi_offers();?><div class="center block"><h2>Welcher Look passt zu dir?</h2><a class="btn" href="<?=fi_url('look')?>">Look finden</a></div>
<?php }elseif($key==='impressum'||$key==='datenschutz'){
if(get_theme_mod('fi_contact'))fi_contact();
if($key==='impressum'):?>
<h2>Bildnachweise</h2><p>Beispielbilder unter der <a class="link" href="https://unsplash.com/license">Unsplash-Lizenz</a>. Sie zeigen keine Auftragsarbeiten von Indira.</p>
<ul><?php foreach(['JT6U9XE-pZ0'=>'Titelbild','zuygA0Zmlxs'=>'Fantasy','iNBVqzsnu0M'=>'Königlich','4P_N4nxp1UM'=>'Zart','E6GngziykS0'=>'Natürlich','DVYp1Hl0XxY'=>'Kraftvoll','fAqnbHS9hoU'=>'Glamour','_4hAl8B8RMk'=>'Lichterkette','BGpVqGBV9c0'=>'Detail','rDEOVtE7vOs'=>'Am See'] as $id=>$name):?>
<li><a class="link" href="https://unsplash.com/photos/<?=$id?>"><?=$name?></a></li><?php endforeach;?></ul>
<?php endif;}endif;endif;?>
</div>
<?php get_footer();
