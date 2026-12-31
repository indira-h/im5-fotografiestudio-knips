<?php
defined('ABSPATH') || exit;

// Zwei Teile pro Motiv. Bei gemischten Looks bleiben Bildidee und Schluss getrennt.
function fi_looks(){
    return [
        'frei'=>[
            'ruhe'=>['see','Du stehst bis zu den Knien im See, und der Wind macht mit deinen Haaren, was er will.','Atme einmal tief durch, mehr musst du gerade nicht tun.'],
            'freude'=>['licht','Wir rennen ins Wasser, es spritzt, und deine Haare fliegen in alle Richtungen.','Lach so laut, wie du willst, ich drücke im richtigen Moment ab.'],
            'waerme'=>['sonne','Die Abendsonne liegt auf dem Wasser, und du hältst dein Gesicht mitten hinein.','Dein Blick sagt: Schön, dass du da bist.'],
            'stolz'=>['natur','Du stehst am Ufer, der Wind kommt von vorn, und du weichst keinen Schritt zurück.','Dieses Bild hängst du auf und sagst: Ja, das bin ich.'],
            'offen'=>['blick','Deine Haare sind nass, die Schminke darf verlaufen, und das Wasser trägt dich.','Hier musst du niemandem etwas beweisen.'],
            'geheimnis'=>['abend','Die Sonne ist weg, das Meer ist fast schwarz, und du schaust an mir vorbei.','Was du gerade denkst, behältst du für dich.']
        ],
        'traum'=>[
            'ruhe'=>['see','Du kniest auf dem Steg im Wald, und deine Fingerspitzen berühren das stille Wasser.','Wir lassen uns Zeit, bis du die Kamera vergessen hast.'],
            'freude'=>['licht','Du spazierst zwischen hohen Tannen, und die tiefe Sonne läuft dir hinterher.','So fühlt sich ein Tag an, auf den du dich freust.'],
            'waerme'=>['fantasy','Schmetterlinge sitzen auf deinem Gesicht, das Licht ist warm, und du schaust mir ruhig in die Augen.','Denk an einen Menschen, den du liebst, und ich halte diesen Blick fest.'],
            'stolz'=>['glamour','Rotes Licht liegt auf deinem Gesicht, auf deinem Kleid blühen Rosen, und dein Blick weicht mir nicht aus.','Was schön ist, bestimmst heute du.'],
            'offen'=>['gras','Der Farn verdeckt dein halbes Gesicht, und du kommst erst hervor, wenn du magst.','Du darfst auch mal nicht lächeln.'],
            'geheimnis'=>['glas','Deine Wange berührt das Wasser, und dein Spiegelbild schaut genauso still wie du.','Ein bisschen Rätsel darf bleiben.']
        ],
        'mutig'=>[
            'ruhe'=>['glamour','Rundherum blinkt die Stadt, und du lehnst ruhig im roten Licht an der Wand.','Du brauchst keine grosse Geste, dein Blick reicht.'],
            'freude'=>['gras','Über dir leuchten hundert bunte Lichter wie auf dem Jahrmarkt, und du strahlst mit ihnen um die Wette.','Wenn jemand schaut, lachst du erst recht.'],
            'waerme'=>['blick','Hinter dir ist alles schwarz, du legst den Kopf schräg und lächelst mich offen an.','Mut kann auch ganz herzlich aussehen.'],
            'stolz'=>['glamour','Alles ist rot, dein Kleid, die Wand, das Licht, und du stehst da, als wäre es für dich gemacht.','Heute machst du dich keinen Zentimeter kleiner.'],
            'offen'=>['sonne','Nur ein rotes Licht ist an, und du schaust direkt hinein, ohne dich zu verstellen.','Sich so zu zeigen, braucht am meisten Mut.'],
            'geheimnis'=>['krone','Rot auf der einen Seite, Blau auf der anderen, und dazwischen Schattenstreifen auf deinem Gesicht.','Sollen die anderen ruhig raten.']
        ],
        'stark'=>[
            'ruhe'=>['stark','Ein Stuhl, eine leere Wand, alles schwarzweiss, und du sitzt einfach da.','Deine Stärke muss nicht laut sein.'],
            'freude'=>['licht','Du trägst die strenge Weste mit Nadelstreifen und fängst plötzlich an zu lachen.','Wer stark ist, darf auch Quatsch machen.'],
            'waerme'=>['sonne','Du stützt das Kinn in beide Hände und lachst, bis deine Augen zu sind.','Bei dir weiss man sofort, woran man ist.'],
            'stolz'=>['krone','Ein grosser schwarzer Blazer, gerader Rücken, dein Schatten hart an der Wand.','Such dir aus, wem du dieses Bild zuerst zeigst.'],
            'offen'=>['detail','In Schwarzweiss sieht man jede Linie in deinem Gesicht, und jede gehört zu dir.','Den richtigen Winkel suche ich, du darfst einfach du sein.'],
            'geheimnis'=>['glas','Das Licht kommt durch die Jalousie, und auf deinem Gesicht wechseln sich Hell und Dunkel ab.','Man schaut zweimal hin und weiss immer noch nicht alles.']
        ],
        'nah'=>[
            'ruhe'=>['detail','Du schliesst die Augen, und ein Palmblatt legt seinen Schatten über dein Gesicht.','Wir machen Musik an oder sind still, ganz wie es dir guttut.'],
            'freude'=>['licht','Ich sage hinter der Kamera etwas Dummes, und deine Augen lachen schon, bevor du es tust.','Kein Mensch lacht wie du, und das soll man sehen.'],
            'waerme'=>['sonne','Warmes Licht fällt von oben auf dein Gesicht, und du geniesst es mit geschlossenen Augen.','So sehen dich die Menschen, die dich lieben.'],
            'stolz'=>['blick','Sonnenstreifen liegen auf deinem Gesicht, und dein Blick hält der Kamera stand.','Du erkennst dich sofort wieder und magst, was du siehst.'],
            'offen'=>['detail','Kaum Schminke, kein Filter, nur dein Blick und Licht auf der Haut.','Perfekt brauche ich nicht, echt ist mir lieber.'],
            'geheimnis'=>['zart','Feine Spitze liegt über deinem Gesicht, und deine Augen bleiben geschlossen.','Den Rest erzählst du, wenn du willst.']
        ]
    ];
}

// Beim Update die bisherigen Demo-Einträge anhand ihrer Inhalte erkennen.
// Die IDs bleiben erhalten, damit Links und Zuordnungen weiter funktionieren.
function fi_knips($fresh=false){
    $pages=get_option('fi_pages');
    if(!$pages || get_option('fi_knips_version'))return;
    if(!$fresh && !current_user_can('manage_options'))return;
    if(get_option('blogname')==='Fotografie Indira')update_option('blogname','Fotografiestudio Knips');
    if(empty($pages['kontakt'])){
        $pages['kontakt']=fi_make('page','Kontakt','',count($pages));
        update_option('fi_pages',$pages);
    }
    $bio=get_post($pages['ich']);
    if($bio && $bio->post_content==='Ich bin Indira. Am liebsten fotografiere ich die kleinen Momente zwischen zwei Posen. Wenn du den Blick abwendest, kurz lachst oder für einen Moment vergisst, dass da eine Kamera ist.'){
        wp_update_post(['ID'=>$bio->ID,'post_content'=>'Ich habe Bilder von mir gesehen und gedacht: Das bin ich nicht. Mir fehlte das Echte. Also bin ich der Sache nachgegangen und habe mich informiert, wie man richtig posiert.

Dabei hat mich etwas gestört: Warum muss der Mensch vor der Kamera gut posieren, damit das Bild gut wird? Du siehst dich ja nicht und kannst nur raten. Den richtigen Winkel zu finden, ist mein Job.

Wir schauen in den Spiegel und sehen nur die eine Stelle, die uns stört. Das grosse Ganze vergessen wir. Und weil uns überall Filter begegnen, halten wir für schön, was wir am meisten sehen. Ich möchte, dass du selbst bestimmst, was schön ist. Schön sein ist ein Gefühl.']);
    }
    $legal=get_post($pages['impressum']);
    if($legal && $legal->post_content==='Fotografie Indira ist ein Studienprojekt im Modul Interaktive Medien V an der Fachhochschule Graubünden. Die Bilder sind lizenzierte Beispiele. Die Bildnachweise findest du unten.'){
        wp_update_post(['ID'=>$legal->ID,'post_content'=>str_replace('Fotografie Indira','Fotografiestudio Knips',$legal->post_content)]);
    }
    $existing=[];
    foreach(['angebot','welt','gefuehl','serie'] as $type){
        foreach(fi_items($type) as $p)$existing[$type][$p->post_title]=$p;
    }
    $put=function($type,$old,$before,$title,$text,$order,$image='',$excerpt='')use($fresh,$existing){
        if($fresh){
            $id=fi_make('fi_'.$type,$title,$text,$order,$image);
            if($id && $excerpt!=='')wp_update_post(['ID'=>$id,'post_excerpt'=>$excerpt]);
            return $id;
        }
        $p=$existing[$type][$old]??null;
        if(!$p || $p->post_content!==$before || has_post_thumbnail($p) || ($type!=='welt' && $p->post_excerpt!==''))return 0;
        $id=wp_update_post(['ID'=>$p->ID,'post_title'=>$title,'post_content'=>$text,'post_excerpt'=>$excerpt,'menu_order'=>$order]);
        if($id && $image)update_post_meta($id,'_fi_image',$image);
        return $id;
    };
    $portrait=$put('angebot','Porträt','Ein Shooting für Bilder, die nach dir aussehen.','Porträt','Du musst nicht posen können. Den richtigen Winkel zu finden, ist mein Job. Du darfst die Kamera einfach vergessen.',0,'natur',"Du, so wie du bist.\nPosieren musst du nicht können.");
    $signature=$put('angebot','Signature-Shooting mit Styling','Mit Styling und gemeinsamer Vorbereitung deines Looks.','Signature-Shooting mit Styling','Kleidung, Haare, Make-up und Ort planen wir zusammen, bis sich alles nach dir anfühlt.',1,'krone','Deinen Look planen wir zusammen, von Kopf bis Fuss.');
    $offers=[$portrait?:($existing['angebot']['Porträt']->ID??0),$signature?:($existing['angebot']['Signature-Shooting mit Styling']->ID??0)];
    // Die Konditionen bleiben nach der Ersteinrichtung unter «Angebote» frei editierbar.
    if($fresh){
        foreach([[$portrait,'60 Minuten','CHF 250.–'],[$signature,'120 Minuten','CHF 490.–']] as [$id,$duration,$price]){
            if(!$id)continue;
            update_post_meta($id,'_fi_duration',$duration);
            update_post_meta($id,'_fi_price',$price);
        }
    }
    $oldWorlds=[
        ['Fantasy','Feen, Hexen, Vampire','Ein verwunschener Wald, fliessender Stoff und ein Hauch von Magie.','fantasy',1],
        ['Königlich','Samt, Gold, grosse Roben','Warme Goldtöne und schwere Stoffe rahmen dein Gesicht ein.','krone',1],
        ['Zart','Leicht und romantisch','Durchscheinende Stoffe und weiches Licht zeichnen feine Konturen.','zart',0],
        ['Natürlich','Draussen und ungestellt','Wir folgen dem Tageslicht und lassen dem Wind freien Lauf.','natur',0],
        ['Kraftvoll','Klar, dunkel, markant','Kontraste und ein direkter Blick geben dir Raum.','stark',0],
        ['Glamour','Glanz und Abendlicht','Satte Farben und kleine Lichtreflexe bringen dein Styling zum Leuchten.','glamour',1]
    ];
    $worlds=[
        [3,'frei','Frei','Wasser, Wind, fliegende Haare','natur',1],
        [0,'traum','Verträumt','Wald, Blumen, Spiegelungen','fantasy',1],
        [5,'mutig','Mutig','Neon, Rot, Nacht','glamour',1],
        [4,'stark','Stark','Schwarzweiss, klare Linien','stark',0],
        [2,'nah','Nah','Gesicht, Blick, Licht auf der Haut','detail',0]
    ];
    foreach($worlds as $order=>[$i,$key,$title,$short,$image,$offer]){
        [$old,$excerpt,$before,,$previous]=$oldWorlds[$i];
        if(!$fresh && ($existing['welt'][$old]->post_excerpt??'')!==$excerpt)continue;
        $id=$put('welt',$old,$before,$title,$short,$order,$image,$short);
        if(!$id)continue;
        update_post_meta($id,'_fi_key',$key);
        if($fresh || (int)get_post_meta($id,'_fi_offer',true)===$offers[$previous])update_post_meta($id,'_fi_offer',$offers[$offer]);
    }
    $unused=$existing['welt']['Königlich']??null;
    if($unused && $unused->post_content===$oldWorlds[1][2] && $unused->post_excerpt===$oldWorlds[1][1] && !has_post_thumbnail($unused)){
        wp_update_post(['ID'=>$unused->ID,'post_status'=>'draft']);
    }
    $oldFeel=['Leicht'=>'Wir halten Bewegung fest.','Verspielt'=>'Du probierst spontan neue Gesten aus.','Ruhig'=>'Wir nehmen uns Zeit für stille Momente.','Stark'=>'Wir arbeiten mit einer aufrechten Haltung.','Verletzlich'=>'Nähe entsteht in deinem Tempo.','Geheimnisvoll'=>'Schatten lassen einen Teil der Geschichte offen.'];
    foreach([
        ['Ruhig','ruhe','Ruhe','Ich bin ganz bei mir.'],
        ['Verspielt','freude','Lebensfreude','Ich lache, wie ich lache.'],
        ['Leicht','waerme','Wärme','Ich zeige mein Herz.'],
        ['Stark','stolz','Stolz','Ja, das bin ich.'],
        ['Verletzlich','offen','Verletzlichkeit','Ich muss nichts verstecken.'],
        ['Geheimnisvoll','geheimnis','Geheimnis','Ich verrate nicht alles.']
    ] as $order=>[$old,$key,$title,$text]){
        $id=$put('gefuehl',$old,$oldFeel[$old],$title,$text,$order);
        if($id)update_post_meta($id,'_fi_key',$key);
    }
    $series=[
        ['Im Freien','Porträt','natur','Ein später Nachmittag zwischen Wiese und Wasser.','see,licht'],
        ['Abendlicht','Signature','glamour','Wenn die letzten warmen Farben auf dunkle Schatten treffen.','krone,gras'],
        ['Hinter Glas','Porträt','zart','Spitze, Reflexe und feine Linien verändern den Blick auf ein Gesicht.','detail,stark'],
        ['Waldwesen','Signature','fantasy','Eine Geschichte aus Laub und Gold.','krone,natur'],
        ['Konturen','Porträt','stark','Eine Bewegung bleibt als zweite Silhouette stehen.','detail,see'],
        ['Aus Gold','Signature','krone','Zwischen Samt, Licht und einem stillen Blick.','fantasy,glamour']
    ];
    foreach([
        [3,'Im Wald','fantasy','Am Anfang war da viel Nervosität. Dann kamen das Moos unter den Füssen und der stille See, und irgendwann war die Kamera vergessen.','gras,detail,see'],
        [1,'Abendlicht','abend','Die letzten Sonnenstrahlen, ein warmer Wind und Zeit, um anzukommen.','sonne,licht,natur'],
        [0,'Am Wasser','see','Ein später Nachmittag zwischen Wiese und Wasser.','natur,licht,abend'],
        [2,'Hinter Glas','glas','Reflexe und feine Linien verändern den Blick auf ein Gesicht.','detail,stark,zart'],
        [4,'Schwarz auf Schwarz','stark','Eine Bewegung bleibt als zweite Silhouette stehen.','detail,krone,glas'],
        [5,'Neonnacht','glamour','Satte Farben und kleine Lichtreflexe bringen dein Styling zum Leuchten.','krone,gras,abend']
    ] as $order=>[$i,$title,$image,$text,$gallery]){
        [$old,$cat,,$before,$examples]=$series[$i];
        if(!$fresh && get_post_meta($existing['serie'][$old]->ID??0,'_fi_examples',true)!==$examples)continue;
        $id=$put('serie',$old,$before,$title,$text,$order,$image);
        if(!$id)continue;
        if($fresh)wp_set_object_terms($id,$cat,'fi_genre');
        update_post_meta($id,'_fi_examples',$gallery);
        update_post_meta($id,'_fi_home',[2=>1,1=>2,3=>3][$order]??0);
    }
    update_option('fi_knips_version',1);
}
add_action('admin_init','fi_knips');

add_action('add_meta_boxes_fi_welt',function($world){
    if(!get_post_meta($world->ID,'_fi_key',true))return;
    add_meta_box('fi_pairs','Look-Finder · Motive und Texte',function($world){
        $row=fi_looks()[get_post_meta($world->ID,'_fi_key',true)]??[];
        echo '<p>Für ein eigenes Bild die ID aus der Mediathek eintragen. Leere Felder verwenden die Vorlage.</p>';
        foreach(fi_items('gefuehl') as $feel){
            $key=get_post_meta($feel->ID,'_fi_key',true);
            if(!isset($row[$key]))continue;
            echo '<details><summary>'.esc_html($feel->post_title).'</summary>';
            foreach(['photo'=>'Bild-ID','scene'=>'Bildidee','end'=>'Schlusssatz'] as $field=>$label){
                $name='fi_'.$field.'_'.$key;
                $hint=match($field){'photo'=>'','scene'=>$row[$key][1],'end'=>$row[$key][2]};
                echo '<p><label>'.$label.'<input class="widefat" name="'.esc_attr($name).'" placeholder="'.esc_attr($hint).'" value="'.esc_attr(get_post_meta($world->ID,'_'.$name,true)).'"></label></p>';
            }
            echo '</details>';
        }
    },'fi_welt');
});
add_action('save_post_fi_welt',function($id){
    if(!wp_verify_nonce(fi_input('fi_meta_nonce'),'fi_meta') || !current_user_can('edit_post',$id) || wp_is_post_revision($id))return;
    foreach(fi_looks()[get_post_meta($id,'_fi_key',true)]??[] as $key=>$look){
        foreach(['photo','scene','end'] as $field){
            $name='fi_'.$field.'_'.$key;
            if(!isset($_POST[$name]))continue;
            $value=sanitize_text_field(fi_input($name));
            if($field==='photo' && $value!=='' && (!ctype_digit($value) || !wp_attachment_is_image((int)$value)))continue;
            update_post_meta($id,'_'.$name,wp_slash($value));
        }
    }
});
