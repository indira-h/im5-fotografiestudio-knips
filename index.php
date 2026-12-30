<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/module.php';
get_header();
$key=array_search(get_queried_object_id(),get_option('fi_pages',[]),true);
?>
<div class="wrap inner">
<?php if(is_404()||!is_singular()):?>
    <h1>Seite nicht gefunden</h1><a class="link" href="<?=fi_url()?>">Zur Startseite</a>
<?php elseif(is_singular('fi_serie')):the_post();
    $example=!has_post_thumbnail() && !has_block('gallery') && !has_block('image') && get_post_meta(get_the_ID(),'_fi_examples',true);
    ?>
    <a class="link" href="<?=fi_url('portfolio')?>">Alle Serien</a>
    <div class="title">
        <div><h1><?php the_title();?></h1><span><?=esc_html(implode(' · ',wp_get_post_terms(get_the_ID(),'fi_genre',['fields'=>'names'])))?></span></div>
        <?php if($example):?><div><?php the_content();?></div><?php endif;?>
    </div>
    <?=fi_image(get_post(),'','cover',true)?>
    <?php if($example):?>
        <div class="pair"><?php foreach(array_filter(explode(',',get_post_meta(get_the_ID(),'_fi_examples',true))) as $img)echo fi_image($img);?></div>
    <?php else:?>
        <div class="prose series-content"><?php the_content();?></div>
    <?php endif;fi_cta();?>
<?php elseif($key==='look'):fi_look();
elseif($key==='termin'):fi_booking();
elseif($key==='start'):?><a class="btn" href="<?=fi_url()?>">Zur Startseite</a>
<?php else:the_post();
if($key==='ich'): ?>
    <section class="feature bio">
        <?=fi_image(get_post(),'','',true,'kamera')?>
        <div><h1><?php the_title();?></h1><?php the_content();?>
            <a class="link" href="<?=fi_url('portfolio')?>">Meine Bilder ansehen</a>
        </div>
    </section>
    <section class="block">
        <h2>So läuft ein Shooting ab</h2>
        <ol class="steps">
            <li><h3>Du buchst</h3><p>Wähle dein Shooting und einen freien Termin. Ich melde mich per E-Mail bei dir.</p></li>
            <li><h3>Wir besprechen</h3><p>Wir stimmen Ort, Kleidung und Licht auf dich ab. Wenn du magst, starten wir mit deinem Moodboard.</p></li>
            <li><h3>Wir fotografieren</h3><p>Ich zeige dir, wohin mit den Händen und wie du dich vor der Kamera bewegen kannst.</p></li>
            <li><h3>Du wählst aus</h3><p>Wir schauen uns die Bilder an. Du entscheidest, welche dir am besten gefallen. Ich bearbeite deine Auswahl.</p></li>
        </ol>
    </section>
    <section class="faq">
        <h2>Häufige Fragen</h2>
        <div>
            <details><summary>Brauche ich Erfahrung vor der Kamera?</summary><p>Nein. Wir fangen mit einfachen Bewegungen an und nehmen uns Zeit, bis du dich wohlfühlst.</p></details>
            <details><summary>Was ziehe ich an?</summary><p>Bring etwas mit, in dem du dich wohlfühlst. Farben und Styling stimmen wir vorab zusammen ab.</p></details>
            <details><summary>Kann ich eigene Ideen einbringen?</summary><p>Sehr gerne. Schreib sie ins Nachrichtenfeld oder bring ein paar Bilder als Inspiration mit.</p></details>
            <details><summary>Was, wenn ich noch keinen Look im Kopf habe?</summary><p>Probier im <a class="link" href="<?=fi_url('look')?>">Look-Finder</a> verschiedene Stimmungen aus. Die Details besprechen wir gemeinsam.</p></details>
        </div>
    </section>
    <?php fi_cta();else:?>
    <h1><?php the_title();?></h1>
    <div class="prose"><?php the_content();?></div>
    <?php if($key==='portfolio'):fi_gallery();fi_cta();
    elseif($key==='angebote'):fi_offers();?>
        <section class="wash center cta"><h2>Welcher Look passt zu dir?</h2>
            <p>Entdecke in zwei Schritten, was dir gefällt.</p>
            <a class="btn" href="<?=fi_url('look')?>">Look finden</a>
        </section>
    <?php elseif(in_array($key,['impressum','datenschutz'],true)):?>
        <div class="prose credits">
        <?php if(get_theme_mod('fi_contact'))fi_contact();
        if($key==='impressum'):?>
        <h2>Bildnachweise</h2><p>Die Beispielbilder stammen von <a class="link" href="https://unsplash.com/license">Unsplash</a>. Sie zeigen keine Auftragsarbeiten von Indira.</p>
        <ul><?php foreach(['TI955rfRPeM'=>'Titelbild · Howen','Sxw7hTHL6TY'=>'Kamera · Camila Cordeiro','8PSRZw4uxdg'=>'Sonne · Brooke Cagle','ZT0b8vmV_vs'=>'Blick · Brooke Cagle','52XuIhCEcuU'=>'Glas · Skyler King','JT6U9XE-pZ0'=>'Gegenlicht','zuygA0Zmlxs'=>'Fantasy','iNBVqzsnu0M'=>'Königlich','4P_N4nxp1UM'=>'Zart','E6GngziykS0'=>'Natürlich','DVYp1Hl0XxY'=>'Kraftvoll','fAqnbHS9hoU'=>'Glamour','_4hAl8B8RMk'=>'Lichterkette','BGpVqGBV9c0'=>'Detail','rDEOVtE7vOs'=>'Am See'] as $id=>$name):?>
<li><a class="link" href="https://unsplash.com/photos/<?=$id?>"><?=$name?></a></li><?php endforeach;?></ul>
        <?php endif;?>
        </div>
    <?php endif;endif;endif;?>
</div>
<?php get_footer();?>
