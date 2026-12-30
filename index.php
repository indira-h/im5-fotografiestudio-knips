<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/module.php';
get_header();
$key=array_search(get_queried_object_id(),get_option('fi_pages',[]),true);
?>
<div class="wrap inner">
<?php if(is_404()||!is_singular()):?>
    <section class="missing"><h1>Hier ist nichts.</h1>
    <p>Diese Seite gibt es nicht oder nicht mehr. Schau dir stattdessen Bilder an oder finde deinen Look.</p>
    <div class="actions"><a class="btn" href="<?=fi_url()?>">Zur Startseite</a><a class="link" href="<?=fi_url('portfolio')?>">Portfolio ansehen</a><a class="link" href="<?=fi_url('look')?>">Look finden</a></div></section>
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
elseif($key==='kontakt'):fi_question();
elseif($key==='start'):?><a class="btn" href="<?=fi_url()?>">Zur Startseite</a>
<?php else:the_post();
if($key==='ich'): ?>
    <section class="feature bio">
        <?=fi_image(get_post(),'','',true,'kamera')?>
        <div><h1>Auf Bildern von mir habe ich mich nicht wiedererkannt.</h1><?php the_content();?>
            <a class="link" href="<?=fi_url('portfolio')?>">Meine Bilder ansehen</a>
        </div>
    </section>
    <section class="block">
        <h2>So läuft ein Shooting ab</h2>
        <ol class="steps">
            <li><h3>Du buchst</h3><p>Such dir ein Angebot und einen freien Termin aus.</p></li>
            <li><h3>Wir besprechen</h3><p>Was wünschst du dir? Was brauchst du, um dich wohlzufühlen?</p></li>
            <li><h3>Wir fotografieren</h3><p>Mit Musik, mit Gesprächen oder ganz ruhig. So, wie es dir guttut.</p></li>
            <li><h3>Du wählst aus</h3><p>Du nimmst die Bilder, bei denen du sagst: Ja, das bin ich.</p></li>
        </ol>
    </section>
    <section class="faq">
        <h2>Häufige Fragen</h2>
        <div>
            <details open><summary>Ich bin nicht fotogen. Geht das trotzdem?</summary><p>Jeder Mensch ist fotogen. Kaum sagt jemand «Bitte lächeln», weiss man nicht mehr, wie das geht. Darum nehmen wir uns Zeit, bis du die Kamera vergisst.</p></details>
            <details><summary>Was soll ich anziehen?</summary><p>Bring etwas mit, in dem du dich wohlfühlst. Farben und Styling stimmen wir vorab zusammen ab.</p></details>
            <details><summary>Darf ich jemanden mitbringen?</summary><p>Ja, gerne. Gib mir bei der Buchung kurz Bescheid, wer mitkommt.</p></details>
            <details><summary>Werden meine Bilder veröffentlicht?</summary><p>Nur wenn du damit einverstanden bist. Welche Bilder du teilen möchtest, entscheidest du selbst.</p></details>
        </div>
    </section>
    <?php fi_cta();else:?>
    <h1><?php the_title();?></h1>
    <?php if(in_array($key,['impressum','datenschutz'],true)):?>
        <div class="prose wash notice"><strong>Studienprojekt · Entwurf</strong><br>Diese Website dient der Bewertung. Bitte verwende nur Testdaten.</div>
    <?php endif;?>
    <div class="prose"><?php the_content();?></div>
    <?php if($key==='portfolio'):fi_gallery();fi_cta();
    elseif($key==='angebote'):fi_offers();?>
        <section class="wash cta hint"><div><h2>Noch keine klare Idee?</h2>
            <p>Musst du auch nicht haben. Der Look-Finder hilft dir in zwei Schritten.</p></div>
            <a class="btn" href="<?=fi_url('look')?>">Look finden</a>
        </section>
    <?php elseif(in_array($key,['impressum','datenschutz'],true)):?>
        <div class="prose credits">
        <?php if($key==='datenschutz'):?>
            <h2>Wenn du mir schreibst</h2><p>Das Kontaktformular sendet deinen Namen, deine E-Mail-Adresse und deine Nachricht per E-Mail ans Studio. Deine Nachricht dient der Beantwortung deiner Anfrage.</p>
            <h2>Wie du deine Angaben löschen lässt</h2>
        <?php else:?><h2>Kontakt</h2><?php endif;?>
        <a class="link" href="<?=fi_url('kontakt')?>">Schreib mir über das Kontaktformular</a>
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
