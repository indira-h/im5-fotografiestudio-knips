<?php
defined('ABSPATH') || exit;
function fi_worlds($home=false){ ?>
<div class="worlds"><?php foreach(fi_items('welt') as $p):
    $offer=(int)get_post_meta($p->ID,'_fi_offer',true);
    if($home):?><a class="world" href="<?=fi_url('look',['welt'=>$p->ID])?>">
    <?php else:?><button type="button" class="world" aria-pressed="false" data-id="<?=$p->ID?>" data-offer="<?=$offer?>" data-text="<?=esc_attr(fi_text($p))?>"><?php endif;?>
    <span class="frame"><?=fi_image($p)?></span><span class="label"><?=esc_html($p->post_title)?></span><small><?=esc_html($p->post_excerpt)?></small>
    <?=$home?'</a>':'</button>'?>
<?php endforeach;?></div><?php
}
function fi_gallery($home=false){
    $series=fi_items('serie');
    if($home)$series=array_slice($series,0,3);
    else { ?>
    <div class="filters"><button data-filter="all" aria-pressed="true">Alle</button>
    <?php foreach(get_terms(['taxonomy'=>'fi_genre','hide_empty'=>true]) as $cat):?>
    <button data-filter="<?=$cat->term_id?>" aria-pressed="false"><?=esc_html($cat->name)?></button>
    <?php endforeach;?></div><?php } ?>
    <div class="gallery <?=$home?'selection':''?>">
    <?php foreach($series as $s):$cats=get_the_terms($s,'fi_genre')?:[];?>
    <a class="series" data-cat="<?=esc_attr(implode(' ',wp_list_pluck($cats,'term_id')))?>" href="<?=esc_url(get_permalink($s))?>">
        <span class="frame"><?=fi_image($s)?></span><h3><?=esc_html($s->post_title)?></h3><small><?=esc_html(implode(' · ',wp_list_pluck($cats,'name')))?></small>
    </a><?php endforeach;?></div><?php
}
function fi_offers($short=false){
    foreach(fi_items('angebot') as $p): ?>
    <article class="<?=$short?'row':'offer'?>">
    <?php if(!$short)echo fi_image($p);?><h3><?=esc_html($p->post_title)?></h3>
    <div><?=apply_filters('the_content',$p->post_content)?></div>
    <div>Dauer <?=esc_html(get_post_meta($p->ID,'_fi_duration',true)?:'folgt')?><br>Preis <?=esc_html(get_post_meta($p->ID,'_fi_price',true)?:'folgt')?></div>
    <a class="<?=$short?'link':'btn'?>" href="<?=fi_url('termin',['angebot'=>$p->ID])?>">Termin wählen</a>
    </article><?php endforeach;
}
function fi_cta(){?>
<section class="wrap block center"><h2>Du weisst schon, was du möchtest?</h2><p>Dann such dir direkt einen freien Termin aus.</p><a class="btn" href="<?=fi_url('termin')?>">Termin buchen</a></section>
<?php }
function fi_look(){ ?>
<noscript>Für den Look-Finder brauchst du JavaScript. <a class="link" href="<?=fi_url('termin')?>">Direkt zur Buchung</a></noscript>
<div id="finder">
<section><p class="step">Look-Finder · 1 von 2</p><h1 tabindex="-1">Welche Welt passt zu dir?</h1>
<p>Wähle eine oder zwei Welten. Die erste bestimmt das Angebot.</p>
<?php fi_worlds();?><div class="apart"><span aria-live="polite" id="n-world"></span><button class="btn" id="world-next" disabled>Weiter</button></div></section>
<section hidden class="split"><div id="portrait"></div><div>
<p class="step">Look-Finder · 2 von 2</p><h1 tabindex="-1">Wie möchtest du dich fühlen?</h1>
<p>Wähle zwei oder drei Gefühle.</p>
<div class="feelings"><?php foreach(fi_items('gefuehl') as $p):?>
<button data-id="<?=$p->ID?>" data-text="<?=esc_attr(fi_text($p))?>" aria-pressed="false"><?=esc_html($p->post_title)?></button>
<?php endforeach;?></div>
<p id="n-feel" aria-live="polite"></p><div class="apart"><button class="link" data-back>Zurück</button><button class="btn" id="result-next" disabled>Look ansehen</button></div></div></section>
<section hidden><p class="step">Dein Look</p>
<div class="split"><div class="mood" id="mood"></div><div><h1 id="result-title" tabindex="-1"></h1><p id="mood-text"></p><p id="feel-text"></p><p id="recommend"></p><button class="link" data-back>Auswahl ändern</button></div></div>
<div class="wash wishes"><div><h2>Was wünschst du dir?</h2><p>Jedes Shooting ist anders. Dein Look ist ein Ausgangspunkt. Erzähl mir, was du mitbringen oder ausprobieren möchtest.</p></div><div>
<label for="ideas">Deine Ideen (freiwillig)</label><textarea id="ideas" rows="4" maxlength="2000"></textarea>
<a class="btn" data-offers="<?=esc_attr(wp_json_encode(wp_list_pluck(fi_items('angebot'),'post_title','ID')))?>" id="with-look" href="<?=fi_url('termin',['look'=>1])?>">Mit diesem Look buchen</a>
</div></div></section></div>
<?php }
function fi_booking(){
    $slots=fi_free();$offers=fi_items('angebot');?>
    <h1>Termin buchen</h1>
    <?php if(!$slots||!$offers):?>
    <div class="empty"><h2>Im Moment ist kein Termin frei.</h2><p>Du hast schon ein Datum im Kopf? Melde dich bei mir, dann schauen wir gemeinsam.</p><?php if(get_theme_mod('fi_contact')):fi_contact();else:?>
    <form id="question" method="post" action="<?=esc_url(admin_url('admin-ajax.php'))?>">
    <?php wp_nonce_field('fi_booking','nonce',false);?>
    <input type="hidden" name="action" value="fi_contact">
    <label class="trap" aria-hidden="true">Website<input tabindex="-1" name="website" autocomplete="off"></label>
    <label>E-Mail<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
    <label>Deine Nachricht<textarea rows="4" name="notes" required maxlength="2000"></textarea></label>
    <p>Deine Nachricht geht an das Studio. <a href="<?=fi_url('datenschutz')?>">Datenschutz</a></p>
    <button class="btn">Nachricht senden</button><p role="status"></p></form>
    <?php endif;?></div>
    <?php return;endif;?>
    <noscript>Bitte aktiviere JavaScript für die Terminwahl oder melde dich direkt. <?php fi_contact();?></noscript>
    <form id="booking" action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post">
    <input type="hidden" name="action" value="fi_book">
    <?php wp_nonce_field('fi_booking','nonce',false);?>
    <input type="hidden" name="worlds"><input type="hidden" name="feel">
    <label class="trap" aria-hidden="true">Website<input tabindex="-1" autocomplete="off" name="website"></label>
    <aside hidden id="look-summary"></aside>
    <fieldset><legend>1. Dein Angebot</legend>
    <?php foreach($offers as $o):?>
    <label class="option"><input type="radio" required name="offer" value="<?=$o->ID?>"> <?=esc_html($o->post_title)?></label>
    <?php endforeach;?></fieldset>
    <fieldset><legend>2. Freien Termin wählen</legend><p>Alle Uhrzeiten in Schweizer Zeit.</p>
    <div class="calendar" data-slots="<?=esc_attr(wp_json_encode($slots))?>">
    <div class="apart"><button type="button" id="prev" aria-label="Vorheriger Monat">←</button><strong aria-live="polite" id="month"></strong><button type="button" id="next" aria-label="Nächster Monat">→</button></div>
    <div id="days"></div><div id="hours" aria-live="polite"></div></div>
    <input type="hidden" name="slot"></fieldset>
    <fieldset><legend>3. Deine Kontaktdaten</legend>
    <label>Name<input name="person" autocomplete="name" maxlength="100" required></label>
    <label>E-Mail<input name="email" type="email" autocomplete="email" maxlength="190" required></label>
    <label>Telefon (freiwillig)<input name="phone" type="tel" autocomplete="tel" maxlength="40"></label>
    <label>Nachricht und Wünsche (freiwillig)<textarea name="notes" rows="5" maxlength="2000"></textarea></label>
    <p>Ich verwende deine Angaben für die Terminplanung. <a class="link" href="<?=fi_url('datenschutz')?>" target="_blank">Datenschutz</a></p>
    <p id="review" aria-live="polite"></p>
    <button class="btn" id="send">Termin anfragen</button><p role="alert" class="error" id="booking-error"></p></fieldset></form>
    <section hidden id="success" tabindex="-1"><h2>Danke für deine Anfrage!</h2><p></p><a href="<?=fi_url()?>" class="link">Zur Startseite</a></section>
<?php }
