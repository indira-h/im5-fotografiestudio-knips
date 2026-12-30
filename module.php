<?php
defined('ABSPATH') || exit;

// Die zusätzlichen Aufnahmen ergänzen nur die Beispielwelten, nie eigene Beitragsbilder.
function fi_details($world){
    if(has_post_thumbnail($world))return;
    $photos=[
        'fantasy'=>['gras','krone','natur'],
        'krone'=>['glamour','detail','fantasy'],
        'zart'=>['detail','blick','sonne'],
        'natur'=>['abend','sonne','licht'],
        'stark'=>['glas','blick','detail'],
        'glamour'=>['abend','krone','blick']
    ];
    foreach($photos[get_post_meta($world->ID,'_fi_image',true)]??[] as $file)echo fi_image($file);
}
function fi_worlds($home=false){ ?>
    <div class="worlds">
    <?php foreach(fi_items('welt') as $p):
        $offer=(int)get_post_meta($p->ID,'_fi_offer',true);
        if($home):?><a class="world" href="<?=fi_url('look',['welt'=>$p->ID])?>">
        <?php else:?><button type="button" class="world" aria-pressed="false" data-id="<?=$p->ID?>" data-offer="<?=$offer?>" data-text="<?=esc_attr(fi_text($p))?>">
        <?php endif;?>
            <span class="frame"><?=fi_image($p)?></span>
            <span class="label"><?=esc_html($p->post_title)?></span>
            <small><?=esc_html($p->post_excerpt)?></small>
            <?php if(!$home):?><template><?php fi_details($p);?></template><?php endif;?>
        <?=$home?'</a>':'</button>'?>
    <?php endforeach;?></div>
<?php }
function fi_gallery($home=false){
    $series=fi_items('serie');
    if($home)$series=array_slice($series,0,3);
    else { ?>
    <div class="filters" role="group" aria-label="Serien filtern"><button data-filter="all" aria-pressed="true">Alle</button>
    <?php foreach(get_terms(['taxonomy'=>'fi_genre','hide_empty'=>true]) as $cat):?>
    <button data-filter="<?=$cat->term_id?>" aria-pressed="false"><?=esc_html($cat->name)?></button>
    <?php endforeach;?></div><?php } ?>
    <div class="gallery <?=$home?'selection':'collection'?>">
    <?php foreach($series as $s):$cats=get_the_terms($s,'fi_genre')?:[];?>
    <a class="series" data-cat="<?=esc_attr(implode(' ',wp_list_pluck($cats,'term_id')))?>" href="<?=esc_url(get_permalink($s))?>">
        <span class="frame"><?=fi_image($s)?></span><h3><?=esc_html($s->post_title)?></h3><small><?=esc_html(implode(' · ',wp_list_pluck($cats,'name')))?></small>
    </a><?php endforeach;?></div><?php
}

function fi_facts($p){?>
    <dl class="facts">
        <div><dt>Dauer</dt><dd><?=esc_html(get_post_meta($p->ID,'_fi_duration',true)?:'folgt')?></dd></div>
        <div><dt>Preis</dt><dd><?=esc_html(get_post_meta($p->ID,'_fi_price',true)?:'folgt')?></dd></div>
    </dl>
<?php }
function fi_offers($short=false){?>
    <div class="offers">
    <?php foreach(fi_items('angebot') as $i=>$p): ?>
        <article class="<?=$short?'row':'feature'?>">
        <?php if(!$short):?>
            <?=fi_image($p,'','',$i===0)?><div>
            <h2><?=esc_html($p->post_title)?></h2>
        <?php else:?>
            <h3><?=esc_html($p->post_title)?></h3>
        <?php endif;?>
            <div><?=apply_filters('the_content',$p->post_content)?></div>
            <?php fi_facts($p);?>
            <a class="<?=$short?'link':'btn'?>" href="<?=fi_url('termin',['angebot'=>$p->ID])?>">Termin wählen</a>
        <?php if(!$short):?></div><?php endif;?>
        </article>
    <?php endforeach;?></div>
<?php }
function fi_cta(){?>
    <section class="wrap center cta">
        <h2>In jedem Menschen steckt ein Model.</h2>
        <p>Auch in dir. Such dir einen freien Termin aus.</p>
        <a class="btn" href="<?=fi_url('termin')?>">Termin buchen</a>
    </section>
<?php }
function fi_look(){ ?>
<noscript>Für den Look-Finder brauchst du JavaScript. <a class="link" href="<?=fi_url('termin')?>">Direkt zur Buchung</a></noscript>
<div id="finder">
    <section class="choose">
        <div class="center">
            <span class="sr">Look-Finder · Schritt 1 von 2</span>
            <h1 tabindex="-1">Welche Seite von dir willst du zeigen?</h1>
            <p>Wähle eine oder zwei Welten. Die erste bestimmt dein Angebot.</p>
        </div>
        <?php fi_worlds();?>
        <div class="apart controls">
            <div class="actions"><span>Du weisst schon, was du möchtest?</span><a class="btn outline" href="<?=fi_url('termin')?>">Direkt buchen</a></div>
            <div class="actions"><span aria-live="polite" id="n-world"></span><button class="btn" id="world-next" disabled>Weiter</button></div>
        </div>
    </section>
    <section hidden class="feature sense">
        <div id="portrait"></div>
        <div>
            <span class="sr">Look-Finder · Schritt 2 von 2</span>
            <h1 tabindex="-1">Was willst du ausstrahlen?</h1>
            <p>Wähle zwei oder drei Gefühle.</p>
            <div class="feelings"><?php foreach(fi_items('gefuehl') as $p):?>
                <button data-id="<?=$p->ID?>" aria-pressed="false">
                    <span class="label"><?=esc_html($p->post_title)?></span>
                    <small><?=esc_html(fi_text($p))?></small>
                </button>
            <?php endforeach;?></div>
            <span id="n-feel" aria-live="polite" class="sr"></span>
            <div class="apart">
                <button class="link" data-back>Zurück</button>
                <button class="btn" id="result-next" disabled>Meinen Look zeigen</button>
            </div>
        </div>
    </section>
    <section hidden class="result">
        <div class="board">
            <div class="mood" id="mood"></div>
            <div>
                <p class="step">Dein Look</p>
                <h1 id="result-title" tabindex="-1"></h1>
                <p id="feel-text"></p><p id="mood-text"></p><p id="feeling-copy"></p>
                <button class="link" data-back>Auswahl ändern</button>
            </div>
        </div>
        <div class="wishes">
            <div>
                <h2>Das passt dazu</h2>
                <div id="recommend" class="wash">
                    <?php foreach(fi_items('angebot') as $p):?>
                        <div data-recommend="<?=$p->ID?>" hidden>
                            <h3><?=esc_html($p->post_title)?></h3>
                            <?=apply_filters('the_content',$p->post_content)?>
                            <?php fi_facts($p);?>
                        </div>
                    <?php endforeach;?>
                    <p hidden id="no-match">Du kannst dein Angebot direkt bei der Buchung wählen.</p>
                </div>
            </div>
            <div>
                <h2><label for="ideas">Was wünschst du dir?</label></h2>
                <p>Jedes Shooting ist anders. Der Look ist ein Ausgangspunkt. Erzähl mir, was du ausprobieren möchtest.</p>
                <textarea id="ideas" rows="4" maxlength="2000" placeholder="Deine Ideen (freiwillig)"></textarea>
                <a class="btn" id="with-look" href="<?=fi_url('termin',['look'=>1])?>">Mit diesem Look buchen</a>
            </div>
        </div>
    </section>
</div>
<?php }
function fi_booking(){
    $slots=fi_free();$offers=fi_items('angebot');?>
    <div class="booking-page"><h1>Termin buchen</h1>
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
    <?php endif;?></div></div>
    <?php return;endif;?>
    <noscript>Bitte aktiviere JavaScript für die Terminwahl. <?php if(get_theme_mod("fi_contact"))fi_contact();?></noscript>
    <form id="booking" action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post">
    <input type="hidden" name="action" value="fi_book">
    <?php wp_nonce_field('fi_booking','nonce',false);?>
    <input type="hidden" name="worlds"><input type="hidden" name="feel">
    <label class="trap" aria-hidden="true">Website<input tabindex="-1" autocomplete="off" name="website"></label>
    <div class="booking-fields">
        <fieldset>
            <legend>Dein Angebot</legend>
            <div class="options">
                <?php foreach($offers as $o):?>
                    <label class="option">
                        <input type="radio" aria-describedby="offer-error" required name="offer" value="<?=$o->ID?>">
                        <span class="offer-title"><?=esc_html($o->post_title)?></span>
                        <small>Dauer <?=esc_html(get_post_meta($o->ID,'_fi_duration',true)?:'folgt')?> · Preis <?=esc_html(get_post_meta($o->ID,'_fi_price',true)?:'folgt')?></small>
                    </label>
                <?php endforeach;?>
            </div>
            <p class="error" id="offer-error"></p>
        </fieldset>
        <fieldset>
            <legend>Dein Termin</legend>
            <div class="calendar" role="group" aria-label="Termin wählen" aria-describedby="slot-error" data-slots="<?=esc_attr(wp_json_encode($slots))?>">
                <div class="apart">
                    <button type="button" id="prev" aria-label="Vorheriger Monat"></button>
                    <strong aria-live="polite" id="month"></strong>
                    <button type="button" id="next" aria-label="Nächster Monat"></button>
                </div>
                <div id="days"></div>
                <div class="key"><span>Frei</span><span>Deine Wahl</span></div>
                <div id="day" aria-live="polite"></div>
                <div id="hours"></div>
                <small>Alle Zeiten in Schweizer Ortszeit.</small>
            </div>
            <p class="error" id="slot-error"></p>
            <input type="hidden" name="slot">
        </fieldset>
        <fieldset>
            <legend>Deine Kontaktdaten</legend>
            <div class="contacts">
                <label>Name<input name="person" autocomplete="name" maxlength="100" required aria-describedby="person-error"><small class="error" id="person-error"></small></label>
                <label>Telefon <span>(freiwillig)</span><input name="phone" type="tel" autocomplete="tel" maxlength="40" aria-describedby="phone-error"><small class="error" id="phone-error"></small></label>
                <label>E-Mail<input name="email" type="email" autocomplete="email" maxlength="190" required aria-describedby="email-error"><small class="error" id="email-error"></small></label>
                <label>Nachricht und Wünsche <span>(freiwillig)</span><textarea name="notes" rows="4" maxlength="2000"></textarea></label>
            </div>
        </fieldset>
    </div>
    <aside id="review" class="wash" aria-label="Zusammenfassung">
        <div class="summary-image">
            <?=fi_image('abend')?>
            <?php foreach($offers as $o):?><template data-preview="<?=$o->ID?>"><?=fi_image($o)?></template><?php endforeach;?>
            <?php foreach(fi_items('welt') as $w):?><template data-world="<?=$w->ID?>"><?=fi_image($w)?></template><?php endforeach;?>
        </div>
        <div>
            <h2>Deine Buchung</h2>
            <dl aria-live="polite">
                <div hidden id="look-summary"><dt>Dein Look</dt><dd></dd></div>
                <div><dt>Angebot</dt><dd id="booking-offer">Noch offen</dd></div>
                <div><dt>Datum</dt><dd id="booking-day">Noch offen</dd></div>
                <div><dt>Uhrzeit</dt><dd id="booking-hour">Noch offen</dd></div>
            </dl>
            <small>Nach deiner Anfrage bestätige ich den Termin persönlich per E-Mail.</small>
        </div>
    </aside>
    <div class="submit">
        <p>Studienprojekt mit Testterminen. Beim Absenden werden E-Mails verschickt. <a class="link" href="<?=fi_url('datenschutz')?>" target="_blank" rel="noopener">Datenschutz</a></p>
        <button class="btn" id="send">Termin anfragen</button>
        <p role="alert" class="error" id="booking-error"></p>
    </div>
    </form>
    <section hidden id="success" tabindex="-1" class="feature">
        <?=fi_image('abend')?>
        <div><h2>Danke für deine Anfrage!</h2><h3></h3><p></p><a href="<?=fi_url()?>" class="link">Zur Startseite</a></div>
    </section>
    </div>
<?php }
