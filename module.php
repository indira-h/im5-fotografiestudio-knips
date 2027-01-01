<?php
defined('ABSPATH') || exit;

// Bilder in Templates laden erst, wenn die gewählte Kombination sichtbar wird.
function fi_motifs($world){
    $side=get_post_meta($world->ID,'_fi_key',true);
    $row=fi_looks()[$side]??[];
    foreach($row as $key=>[$file,$scene,$ending]){
        $image=(int)get_post_meta($world->ID,'_fi_photo_'.$key,true);
        $picture=$image?wp_get_attachment_image($image,'large'):'';
        if(!$picture && !has_post_thumbnail($world))$picture=fi_photo($side.'-'.$key);
        $scene=get_post_meta($world->ID,'_fi_scene_'.$key,true)?:$scene;
        $ending=get_post_meta($world->ID,'_fi_end_'.$key,true)?:$ending;
        yield $key=>[$picture,$scene,$ending];
    }
}
function fi_all_looks(){
    $feelings=fi_items('gefuehl');
    $groups=[];
    $count=0;
    foreach(fi_items('welt') as $world){
        $pairs=iterator_to_array(fi_motifs($world));
        $visible=[];
        foreach($feelings as $feeling){
            $key=get_post_meta($feeling->ID,'_fi_key',true);
            if(isset($pairs[$key]))$visible[]=[$feeling,...$pairs[$key]];
        }
        if($visible)$groups[]=[$world,$visible];
        $count+=count($visible);
    }?>
    <div class="apart overview-head"><h1><?=$count?'Alle '.$count.' Looks':'Alle Looks'?></h1>
    <a class="link" href="<?=fi_url('look')?>">Zum Look-Finder</a></div>
    <?php if(!$count):?><p>Es gibt gerade keine Bildvorschläge. Im Look-Finder kannst du deine Auswahl selbst zusammenstellen.</p><?php endif;?>
    <?php foreach($groups as [$world,$visible]):?>
        <section class="all-looks"><h2><?=esc_html($world->post_title)?></h2>
        <div><?php foreach($visible as [$feeling,$picture,$scene,$ending]):?>
            <a href="<?=fi_url('look',['welt'=>$world->ID,'ausstrahlung'=>$feeling->ID])?>">
                <span class="frame"><?=$picture?:fi_image($world)?></span>
                <h3><?=esc_html($feeling->post_title)?></h3>
                <p><?=esc_html($scene.' '.$ending)?></p>
            </a>
        <?php endforeach;?></div></section>
    <?php endforeach;
}
function fi_details($world){
    foreach(fi_motifs($world) as $key=>[$picture,$scene,$ending]){
        echo '<template data-key="'.esc_attr($key).'" data-scene="'.esc_attr($scene).'" data-end="'.esc_attr($ending).'">'.$picture.'</template>';
    }
}
function fi_worlds($home=false){ ?>
    <div class="worlds">
    <?php foreach(fi_items('welt') as $p):
        $offer=(int)get_post_meta($p->ID,'_fi_offer',true);
        if($home):?><a class="world" href="<?=fi_url('look',['welt'=>$p->ID])?>">
        <?php else:?><button type="button" class="world" data-side="<?=esc_attr(get_post_meta($p->ID,'_fi_key',true))?>" aria-pressed="false" data-id="<?=$p->ID?>" data-offer="<?=$offer?>" data-text="<?=esc_attr(fi_text($p))?>">
        <?php endif;?>
            <span class="frame"><?=fi_image($p)?></span>
            <span class="label"><?=esc_html($p->post_title)?></span>
            <small><?=esc_html($p->post_excerpt)?></small>
            <?php if(!$home):?><?php fi_details($p);?><?php endif;?>
        <?=$home?'</a>':'</button>'?>
    <?php endforeach;?></div>
<?php }
function fi_gallery($home=false){
    $series=fi_items('serie');
    if($home){
        $featured=[];
        foreach($series as $item)if($rank=(int)get_post_meta($item->ID,'_fi_home',true))$featured[$rank]=$item;
        ksort($featured);
        $series=count($featured)===3?$featured:array_slice($series,0,3);
    }
    else { ?>
    <div class="filters" role="group" aria-label="Serien filtern"><button data-filter="all" aria-pressed="true">Alle</button>
    <?php foreach(get_terms(['taxonomy'=>'fi_genre','hide_empty'=>true]) as $cat):?>
    <button data-filter="<?=$cat->term_id?>" aria-pressed="false"><?=esc_html($cat->name)?></button>
    <?php endforeach;?></div><?php } ?>
    <?php if(!$home):?><p class="sr" id="series-count" role="status"></p><?php endif;?>
    <div class="gallery <?=$home?'selection':'collection'?>">
    <?php foreach($series as $s):$cats=get_the_terms($s,'fi_genre')?:[];?>
    <a class="series" data-motif="<?=esc_attr(fi_series_photo($s,$home))?>" data-cat="<?=esc_attr(implode(' ',wp_list_pluck($cats,'term_id')))?>" href="<?=esc_url(get_permalink($s))?>">
        <span class="frame"><?=fi_image($s,'',$home?'teaser':'')?></span><?php $title=esc_html($home && $s->post_title==='Am Wasser'?'Im Freien':$s->post_title);if($home):?><h3><?=$title?></h3><?php else:?><h2><?=$title?></h2><?php endif;?><small><?=esc_html(implode(' · ',wp_list_pluck($cats,'name')))?></small>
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
            <div><?=$short && $p->post_excerpt?nl2br(esc_html($p->post_excerpt)):apply_filters('the_content',$p->post_content)?></div>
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
function fi_look($inline=false){ ?>
<?php if(!$inline):?><noscript>Für den Look-Finder brauchst du JavaScript. <a class="link" href="<?=fi_url('kontakt')?>">Schreib mir direkt</a></noscript><?php endif;?>
<div id="finder">
    <section class="choose">
        <div class="center">
            <span class="sr">Look-Finder · Schritt 1 von 2</span>
            <h1 tabindex="-1">Welche Seite von dir willst du zeigen?</h1>
            <p>Nimm eine oder zwei. Es gibt kein Falsch.</p>
        </div>
        <?php fi_worlds();?>
        <div class="apart controls">
            <?php if($inline):?><button type="button" class="link" data-cancel>Zurück zur Buchung</button>
            <?php else:?><div class="actions"><span>Du weisst schon genau, was du möchtest?</span><a class="btn outline" href="<?=fi_url('termin')?>">Direkt buchen</a></div><?php endif;?>
            <div class="actions"><span aria-live="polite" id="n-world"></span><button class="btn" id="world-next">Weiter</button></div>
        </div>
        <?php if(!$inline):?><div class="center all-link"><a class="link" href="<?=fi_url('look',['ansicht'=>'alle'])?>">Alle Looks ansehen</a></div><?php endif;?>
    </section>
    <section hidden class="feature sense">
        <div id="portrait"><?=fi_photo('15')?></div>
        <div>
            <span class="sr">Look-Finder · Schritt 2 von 2</span>
            <h1 tabindex="-1">Was willst du ausstrahlen?</h1>
            <p>Nimm eins oder zwei.</p>
            <div class="feelings"><?php foreach(fi_items('gefuehl') as $p):?>
                <button data-key="<?=esc_attr(get_post_meta($p->ID,'_fi_key',true))?>" data-id="<?=$p->ID?>" aria-pressed="false">
                    <span class="label"><?=esc_html($p->post_title)?></span>
                    <small><?=esc_html(fi_text($p))?></small>
                </button>
            <?php endforeach;?></div>
            <span id="n-feel" aria-live="polite"></span>
            <div class="apart">
                <button class="link" data-back>Zurück</button>
                <button class="btn" id="result-next">Meinen Look zeigen</button>
            </div>
        </div>
    </section>
    <section hidden class="result">
        <div class="board">
            <div class="mood" id="mood"></div>
            <?php foreach(['frei2','frei3','frei4','20','22','23'] as $motif):?>
                <template data-extra="<?=$motif?>"><?=fi_photo($motif)?></template>
            <?php endforeach;?>
            <div>
                <p class="step">Dein Look</p>
                <h1 id="result-title" tabindex="-1"></h1>
                <p id="feel-text"></p><p id="mood-text"></p><p id="feeling-copy">Der Look ist der Anfang. Jeder Mensch ist anders, darum wird auch dein Shooting anders.</p>
                <button class="link" data-back>Auswahl ändern</button>
                <?php if($inline):?><button type="button" class="link" data-cancel>Abbrechen</button>
                <?php else:?><a class="link" id="reset-look" href="<?=fi_url('look')?>">Nochmals von vorn</a><?php endif;?>
            </div>
        </div>
        <div class="wishes">
            <div>
                <h2>Das passt dazu</h2>
                <div id="recommend" class="wash">
                    <?php foreach(fi_items('angebot') as $p):?>
                        <div data-recommend="<?=$p->ID?>" hidden>
                            <h3><?=esc_html($p->post_title)?></h3>
                            <p class="reason"><?=esc_html($p->post_excerpt?:fi_text($p))?></p>
                            <?php fi_facts($p);?>
                        </div>
                    <?php endforeach;?>
                    <p hidden id="no-match">Du kannst dein Angebot direkt bei der Buchung wählen.</p>
                </div>
            </div>
            <div>
                <h2>Was wünschst du dir?</h2>
                <label for="ideas">Deine Wünsche und Ideen (freiwillig)</label>
                <textarea id="ideas" rows="4" maxlength="2000" placeholder="Ort, Kleidung, Musik oder was du brauchst, um dich wohlzufühlen"></textarea>
                <?php if($inline):?><button type="button" class="btn" id="with-look">Look übernehmen</button>
                <?php else:?><a class="btn" id="with-look" href="<?=fi_url('termin',['look'=>1])?>">Mit diesem Look buchen</a><?php endif;?>
            </div>
        </div>
    </section>
</div>
<?php }
function fi_question(){?>
<section class="feature contact">
    <?=fi_image(get_post(),'','',true,'gras')?>
    <div><div id="write"><h1>Schreib mir</h1>
    <p>Du hast eine Frage oder schon eine eigene Idee? Erzähl mir davon. Ich antworte dir persönlich.</p>
    <form id="question" method="post" action="<?=esc_url(admin_url('admin-ajax.php'))?>">
    <?php wp_nonce_field('fi_booking','nonce',false);?>
    <p role="alert" class="error form-hint"></p>
    <input type="hidden" name="action" value="fi_contact">
    <label class="trap" aria-hidden="true">Website<input tabindex="-1" name="website" autocomplete="off"></label>
    <label>Name<input name="person" autocomplete="name" maxlength="100" required aria-describedby="person-error"><small class="error" id="person-error"></small></label>
    <label>E-Mail<input type="email" name="email" required maxlength="190" autocomplete="email" aria-describedby="email-error"><small class="error" id="email-error"></small></label>
    <label>Deine Nachricht<textarea rows="4" name="notes" required maxlength="2000" aria-describedby="notes-error"></textarea><small class="error" id="notes-error"></small></label>
    <button class="btn">Nachricht senden</button>
    </form>
    <small>Studienprojekt · Bitte nur Testdaten verwenden. Die Nachricht geht per E-Mail ans Studio. Mehr dazu in der <a class="link" href="<?=fi_url('datenschutz')?>">Datenschutzerklärung</a>.</small>
    <p>Du möchtest einen Termin? &nbsp; <a class="link" href="<?=fi_url('termin')?>">Direkt buchen</a></p></div>

    <div hidden id="sent" tabindex="-1"><h1>Danke, <span></span>.<br>Deine Nachricht wurde versendet.</h1>
    <p>Ich antworte dir per E-Mail. Falls du keine Antwort erhältst, melde dich bitte nochmals.</p>
    <div class="actions"><a class="link" href="<?=fi_url('portfolio')?>">Portfolio ansehen</a><a class="link" href="<?=fi_url('look')?>">Look finden</a></div></div></div>
</section>
<?php }
function fi_booking(){
    $slots=fi_free();$offers=fi_items('angebot');?>
    <div class="booking-page"><h1>Termin buchen</h1>
    <?php if(!$offers):?>
    <div class="empty"><h2>Im Moment ist kein Termin frei.</h2><p>Du hast schon ein Datum im Kopf? Melde dich bei mir, dann schauen wir gemeinsam.</p><a class="link" href="<?=fi_url('kontakt',isset($_GET['look'])?['look'=>1]:[])?>">Schreib mir</a></div></div>
    <?php return;endif;?>
    <noscript>Für die Terminwahl brauchst du JavaScript. <a class="link" href="<?=fi_url('kontakt')?>">Schreib mir direkt</a></noscript>
    <form id="booking" action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post">
    <input type="hidden" name="action" value="fi_book">
    <?php wp_nonce_field('fi_booking','nonce',false);?>
    <input type="hidden" name="worlds"><input type="hidden" name="feel">
    <label class="trap" aria-hidden="true">Website<input tabindex="-1" autocomplete="off" name="website"></label>
    <div class="booking-fields">
        <p role="alert" class="error form-hint" id="booking-error"></p>
        <fieldset>
            <legend>1. Angebot</legend>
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
            <legend>2. Termin</legend>
            <div id="no-times" <?=$slots?'hidden':''?>>
                <div class="wash notice"><strong>Zurzeit sind keine Termine frei</strong>
                <p>Schreib mir, wann es dir passen würde. Ich melde mich, sobald neue Termine offen sind.</p></div>
                <a class="btn" href="<?=fi_url('kontakt',isset($_GET['look'])?['look'=>1]:[])?>">Nachricht schreiben</a>
            </div>
            <div <?=$slots?'':'hidden'?> class="calendar" role="group" aria-label="Termin wählen" aria-describedby="slot-error" data-slots="<?=esc_attr(wp_json_encode($slots))?>">
                <div class="apart">
                    <button type="button" id="prev" aria-label="Vorheriger Monat"></button>
                    <select id="month" aria-label="Monat wählen"></select>
                    <span class="sr" id="month-status" aria-live="polite"></span>
                    <button type="button" id="next" aria-label="Nächster Monat"></button>
                </div>
                <div id="days"></div>
                <div class="key"><span>frei</span><span>deine Wahl</span></div>
                <div id="day" aria-live="polite"></div>
                <div id="hours"></div>
                <small>Alle Zeiten in Schweizer Ortszeit.</small>
            </div>
            <p class="error" id="slot-error" tabindex="-1"></p>
            <input type="hidden" name="slot">
        </fieldset>
        <fieldset id="personal" <?=$slots?'':'hidden'?>>
            <legend>3. Deine Angaben</legend>
            <div class="contacts">
                <label>Name<input name="person" autocomplete="name" maxlength="100" required aria-describedby="person-error"><small class="error" id="person-error"></small></label>
                <label>Telefon <span>(freiwillig)</span><input name="phone" type="tel" autocomplete="tel" maxlength="40" aria-describedby="phone-error"><small class="error" id="phone-error"></small></label>
                <label>E-Mail<input name="email" type="email" autocomplete="email" maxlength="190" required aria-describedby="email-error"><small class="error" id="email-error"></small></label>
                <div class="comfort" role="group" aria-labelledby="comfort-title">
                    <p id="comfort-title">Was hilft dir, die Kamera zu vergessen? <span>(freiwillig)</span></p>
                    <?php foreach(fi_comfort() as $item):?><label><input type="checkbox" name="comfort[]" value="<?=esc_attr($item)?>"><?=esc_html($item)?></label><?php endforeach;?>
                </div>
                <label>Nachricht <span>(freiwillig)</span><textarea name="notes" rows="4" maxlength="2000"></textarea></label>
            </div>
        </fieldset>
    </div>
    <aside id="review" class="wash" aria-label="Zusammenfassung">
        <div class="summary-image"><?=fi_photo('37')?></div>
        <div>
            <div class="apart"><h2>Deine Buchung</h2><button type="button" hidden class="link" id="edit-look">Look ändern</button></div>
            <dl aria-live="polite">
                <div hidden id="look-summary"><dt>Deine Seite</dt><dd></dd></div>
                <div hidden id="feel-summary"><dt>Ausstrahlung</dt><dd></dd></div>
                <div><dt>Angebot</dt><dd id="booking-offer">Noch offen</dd></div>
                <div><dt>Termin</dt><dd id="booking-day">Noch offen</dd></div>
                <div><dt>Uhrzeit</dt><dd id="booking-hour">Noch offen</dd></div>
            </dl>
            <small>Nach deiner Anfrage bestätige ich den Termin persönlich per E-Mail.</small>
        </div>
        <p id="look-status" role="status" class="sr"></p>
        <div id="unsure"><h3>Noch keine Idee?</h3><p>Der Look-Finder zeigt dir in zwei Schritten, was zu dir passt.</p><a class="link" id="add-look" href="<?=fi_url('look')?>">Look finden</a></div>
    </aside>
    <div class="submit" <?=$slots?'':'hidden'?>>
        <p>Studienprojekt mit Testterminen. Beim Absenden werden E-Mails verschickt. <a class="link" href="<?=fi_url('datenschutz')?>" target="_blank" rel="noopener">Datenschutz</a></p>
        <button class="btn" id="send">Termin buchen</button>

    </div>
    </form>
    <section hidden id="success" tabindex="-1" class="feature">
        <?=fi_photo('38')?>
        <div><h1>Danke, <span></span>.<br>Ich freue mich auf dich.</h1><p></p><dl></dl><a href="<?=fi_url('portfolio')?>" class="link">Portfolio ansehen</a></div>
    </section>
    </div>
    <template id="edit-finder"><?php fi_look(true);?></template>
<?php }
