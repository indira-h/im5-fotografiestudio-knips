<?php
defined('ABSPATH') || exit;
function fi_table(){ global $wpdb; return $wpdb->prefix.'fi_termine'; }
function fi_schema(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $table=fi_table();
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        starts datetime NOT NULL,
        status varchar(16) NOT NULL DEFAULT 'frei',
        revision int unsigned NOT NULL DEFAULT 0,
        offer varchar(255) NOT NULL DEFAULT '',
        person varchar(100) NOT NULL DEFAULT '',
        email varchar(190) NOT NULL DEFAULT '',
        phone varchar(40) NOT NULL DEFAULT '',
        notes text NOT NULL,
        mood text NOT NULL,
        mail_failed tinyint NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        UNIQUE KEY starts (starts)
    ) ".$wpdb->get_charset_collate().";");
}
function fi_now(){return (new DateTimeImmutable('now',new DateTimeZone('Europe/Zurich')))->format('Y-m-d H:i:s');}
function fi_display($time){return (new DateTimeImmutable($time,new DateTimeZone('Europe/Zurich')))->format('d.m.Y · H:i').' Uhr';}
function fi_free(){
    global $wpdb;
    return $wpdb->get_results($wpdb->prepare("SELECT id, starts FROM ".fi_table()." WHERE status='frei' AND starts>%s ORDER BY starts",fi_now()));
}
function fi_input($field){
    return isset($_POST[$field])&&is_string($_POST[$field])?trim(wp_unslash($_POST[$field])):'';
}
function fi_titles($key,$type,$max){
    $raw=fi_input($key);
    if($raw==='')return [];
    $ids=array_unique(explode(',',$raw));
    if(count($ids)>$max)return false;
    $map=wp_list_pluck(fi_items($type),'post_title','ID');
    $titles=[];
    foreach($ids as $id){
        if(!isset($map[$id]))return false;
        $titles[]=$map[$id];
    }
    return $titles;
}
// Das SMTP-Konto bestimmt den Absender. Antworten gehen an die zuständige Person.
function fi_send_mail($to,$subject,$message,$reply_to){
    if(!is_email($to)||!is_email($reply_to))return false;
    return wp_mail($to,$subject,$message,['Reply-To: '.$reply_to]);
}
function fi_notify($row,$state){
    global $wpdb;
    $title=['offen'=>'Anfrage erhalten','bestätigt'=>'Termin bestätigt','abgesagt'=>'Termin abgesagt'][$state];
    $subject=wp_specialchars_decode(get_bloginfo('name')).' · '.$title;
    $copy=['offen'=>'Deine Anfrage ist vorgemerkt. Die verbindliche Bestätigung folgt separat.','bestätigt'=>'Dein Shooting ist bestätigt. Ich freue mich auf dich!','abgesagt'=>'Dieser Termin wurde abgesagt. Du kannst einen neuen Termin auswählen.'][$state];
    $details=$row->offer."\n".fi_display($row->starts)." (Schweiz)";
    $studio=get_theme_mod('fi_contact')?:get_option('admin_email');
    $customer=fi_send_mail($row->email,$subject,"Hallo ".$row->person.",\n\n".$copy."\n\n".$details."\n\nBei Fragen kannst du direkt auf diese E-Mail antworten.\n\nFotografiestudio Knips",$studio);
    $info=$state==='abgesagt'?'Der Termin ist wieder frei.':'Du findest die Buchung in WordPress unter «Termine».';
    $owner=fi_send_mail($studio,'[Studio] '.$subject,$title."\n".$details."\n\n".$info,$studio);
    $wpdb->update(fi_table(),['mail_failed'=>(int)(!$customer||!$owner)],['id'=>$row->id,'revision'=>$row->revision]);
    return $customer && $owner;
}
function fi_error($msg,$status=400){wp_send_json_error(['message'=>$msg],$status);}
add_action('wp_ajax_fi_book','fi_book');
add_action('wp_ajax_nopriv_fi_book','fi_book');
function fi_guard(){
    if(!check_ajax_referer('fi_booking','nonce',false))fi_error('Bitte lade die Seite neu und versuche es nochmals.',403);
    $rate='fi_rate_'.hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'local',wp_salt());
    $count=(int)get_transient($rate);
    if($count>=8||fi_input('website')!=='')fi_error('Zu viele Anfragen. Versuche es in einigen Minuten erneut.',429);
    set_transient($rate,$count+1,10*MINUTE_IN_SECONDS);
}
add_action('wp_ajax_fi_contact','fi_contact_request');
add_action('wp_ajax_nopriv_fi_contact','fi_contact_request');
function fi_comfort(){return ['Musik','Reden und lachen','Ruhe','Bewegung','Eine Freundin dabei'];}
function fi_contact_request(){
    fi_guard();
    $person=sanitize_text_field(fi_input('person'));
    if(!$person || mb_strlen($person)>100)fi_error('Gib bitte deinen Namen ein.');
    $email=fi_input('email');
    $text=sanitize_textarea_field(fi_input('notes'));
    if(!is_email($email)||strlen($email)>190||!$text||mb_strlen($text)>2000)fi_error('Bitte prüfe deine E-Mail und Nachricht.');
    $studio=get_theme_mod('fi_contact')?:get_option('admin_email');
    if(!fi_send_mail($studio,'Fotografiestudio Knips · Kontaktformular',"Nachricht von ".$person."\nAntwort an: ".$email."\n\n".$text,$email))fi_error('Die Nachricht konnte nicht versendet werden. Bitte versuche es später erneut.',500);
    wp_send_json_success(['message'=>'Danke für deine Nachricht. Ich melde mich per E-Mail.']);
}
function fi_book(){
    global $wpdb;
    fi_guard();
    $name=sanitize_text_field(fi_input('person'));
    $mail=fi_input('email');
    $phone=sanitize_text_field(fi_input('phone'));
    $notes=sanitize_textarea_field(fi_input('notes'));
    $offers=wp_list_pluck(fi_items('angebot'),'post_title','ID');
    $offer=$offers[fi_input('offer')]??'';
    $worlds=fi_titles('worlds','welt',2);
    $feel=fi_titles('feel','gefuehl',2);
    if(!$offer || !$name || mb_strlen($name)>100 || !is_email($mail) || strlen($mail)>190 || mb_strlen($notes)>2000)
        fi_error('Prüfe bitte Angebot, Name, E-Mail und Nachricht.');
    if($phone!=='' && (!preg_match('/^[+0-9 ().\/-]{5,40}$/D',$phone) || strlen(preg_replace('/\D/','',$phone))<5))
        fi_error('Prüfe bitte die Telefonnummer oder lass das Feld leer.');
    if($worlds===false||$feel===false||($worlds && !$feel)||(!$worlds && $feel))fi_error('Dein Look ist nicht mehr verfügbar. Bitte wähle ihn erneut.');
    $choices=$_POST['comfort']??[];
    if(!is_array($choices) || count($choices)>count(fi_comfort()))fi_error('Prüfe bitte deine Wünsche.');
    foreach($choices as $item)if(!in_array($item,fi_comfort(),true))fi_error('Prüfe bitte deine Wünsche.');
    if($choices)$notes=trim($notes."\n\nDas hilft mir: ".implode(', ',array_unique($choices)));
    $id=filter_var(fi_input('slot'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if(!$id)fi_error('Wähle bitte einen freien Termin.');
    $table=fi_table();
    // Vergleich und Reservierung sind ein einziges UPDATE. Nur eine Anfrage kann die freie Zeile ändern.
    $ok=$wpdb->query($wpdb->prepare("UPDATE $table SET status='offen',revision=revision+1,person=%s,email=%s,phone=%s,offer=%s,notes=%s,mood=%s WHERE id=%d AND status='frei' AND starts>%s",$name,$mail,$phone,$offer,$notes,implode(' · ',array_merge($worlds,$feel)),$id,fi_now()));
    if($ok===false)fi_error('Die Speicherung ist fehlgeschlagen. Bitte kontaktiere das Studio.',500);
    if(!$ok){
        $available=fi_free();
        $message=$available
            ? 'Dieser Termin ist nicht mehr frei. Wähle bitte eine andere Uhrzeit. Deine Angaben bleiben erhalten.'
            : 'Der letzte freie Termin wurde gerade vergeben. Bitte melde dich über das Kontaktformular.';
        wp_send_json_error(['message'=>$message,'slots'=>$available],409);
    }
    $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d",$id));
    $sent=fi_notify($row,'offen');
    wp_send_json_success(['date'=>fi_display($row->starts),'mail'=>$sent]);
}
add_action('admin_menu',function(){add_menu_page('Termine','Termine','manage_options','fi-termine','fi_admin','dashicons-calendar-alt',25);});
function fi_holidays($year){
    $key='fi_holidays_'.$year;
    $cached=get_transient($key);
    if($cached!==false)return $cached;
    $res=wp_remote_get(add_query_arg(['countryIsoCode'=>'CH','languageIsoCode'=>'DE','validFrom'=>$year.'-01-01','validTo'=>$year.'-12-31'],'https://openholidaysapi.org/PublicHolidays'),['timeout'=>3,'headers'=>['Accept'=>'application/json']]);
    $days=!is_wp_error($res) && wp_remote_retrieve_response_code($res)===200
        ? json_decode(wp_remote_retrieve_body($res),true) : null;
    $out=[];
    foreach(is_array($days)?$days:[] as $day){
        $date=$day['startDate']??null;
        $label=$day['name'][0]['text']??null;
        if(!is_string($date) || !is_string($label) || trim($label)==='')continue;
        if(!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$date,$parts) ||
            (int)$parts[1]!==$year || !checkdate((int)$parts[2],(int)$parts[3],$year))continue;
        $out[$date][]=trim($label).(empty($day['nationwide'])?' (regional)':'');
    }
    if(!$out){
        // Auch bei einer unbrauchbaren Antwort den Dienst erst nach einer kurzen Pause erneut fragen.
        set_transient($key,[],5*MINUTE_IN_SECONDS);
        return [];
    }
    set_transient($key,$out,DAY_IN_SECONDS);
    return $out;
}
// Nur auf ausdrücklichen Wunsch im Dashboard. Eine erneute Freigabe darf
// bestehende Anfragen, Bestätigungen und individuelle Zeiten nie überschreiben.
function fi_fill_test_year(int $year){
    global $wpdb;
    $table=fi_table();
    $zone=new DateTimeZone('Europe/Zurich');
    $now=fi_now();
    $thisYear=(int)substr($now,0,4);
    if(!in_array($year,[$thisYear,$thisYear+1],true))return false;
    $start=new DateTimeImmutable($year.'-01-01',$zone);
    $end=$start->modify('+1 year');
    $existing=$wpdb->get_col($wpdb->prepare(
        "SELECT starts FROM $table WHERE starts >= %s AND starts < %s",
        $start->format('Y-m-d H:i:s'),$end->format('Y-m-d H:i:s')
    ));
    if($wpdb->last_error)return false;
    $occupied=[];
    foreach($existing as $time)$occupied[substr($time,0,10)][]=substr($time,11,5);
    $times=[];
    for($day=$start;$day<$end;$day=$day->modify('+1 day')){
        $date=$day->format('Y-m-d');
        $morning=$afternoon=false;
        foreach($occupied[$date]??[] as $time){
            if($time<'12:00')$morning=true;
            else $afternoon=true;
        }
        foreach(['10:00'=>$morning,'14:00'=>$afternoon] as $hour=>$taken){
            $value=$date.' '.$hour.':00';
            if(!$taken && $value>$now)$times[]=$value;
        }
    }
    if(!$times)return 0;
    // Ein einziges INSERT. Der eindeutige Startzeitpunkt schützt auch bei parallelen Freigaben.
    $values=implode(',',array_fill(0,count($times),"(%s,'','')"));
    return $wpdb->query($wpdb->prepare("INSERT INTO $table (starts,notes,mood) VALUES $values",$times));
}
add_action('admin_post_fi_manage',function(){
    global $wpdb;
    if(!current_user_can('manage_options'))wp_die('Kein Zugriff');
    check_admin_referer('fi_manage');
    $table=fi_table();
    $op=fi_input('operation');
    $id=absint(fi_input('id'));
    $ver=absint(fi_input('revision'));
    $ok=false;
    if($op==='testjahr'){
        $added=fi_fill_test_year((int)fi_input('year'));
        $result=$added===false?'saved=0':'added='.(int)$added;
        wp_safe_redirect(admin_url('admin.php?page=fi-termine&'.$result));exit;
    }
    if($op==='neu'){
        $value=fi_input('date').' '.fi_input('time');
        $time=DateTimeImmutable::createFromFormat('!Y-m-d H:i',$value,new DateTimeZone('Europe/Zurich'));
        if($time && $time->format('Y-m-d H:i')===$value && $time->getTimestamp()>time() && !$wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE starts=%s",$value.':00'))){
            $ok=$wpdb->insert($table,['starts'=>$value.':00','notes'=>'','mood'=>'']);
        }
    }elseif($op==='entfernen'){
        $ok=$wpdb->delete($table,['id'=>$id,'status'=>'frei','revision'=>$ver]);
    }else{
        $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d AND revision=%d",$id,$ver));
        $past=$row && $row->starts<fi_now();
        if($past && $op==='löschen'){
            $ok=$wpdb->delete($table,['id'=>$id,'revision'=>$ver]);
        }elseif($row && !$past && $op==='bestätigen' && $row->status==='offen'){
            $ok=$wpdb->update($table,['status'=>'bestätigt','revision'=>$ver+1],['id'=>$id,'revision'=>$ver,'status'=>'offen']);
            if($ok){$row->revision++;fi_notify($row,'bestätigt');}
        }elseif($row && !$past && $op==='absagen' && in_array($row->status,['offen','bestätigt'],true)){
            $ok=$wpdb->update($table,['status'=>'frei','revision'=>$ver+1,'person'=>'','email'=>'','phone'=>'','offer'=>'','mood'=>'','notes'=>'','mail_failed'=>0],['id'=>$id,'revision'=>$ver]);
            if($ok){$row->revision++;fi_notify($row,'abgesagt');}
        }
    }
    $view=$op==='neu' && $ok ? substr($value,0,7) : fi_input('monat');
    if(!preg_match('/^(?:anfragen|\d{4}-\d{2})$/D',$view))$view='';
    wp_safe_redirect(add_query_arg(['page'=>'fi-termine','saved'=>$ok?1:0,'monat'=>$view],admin_url('admin.php')));exit;
});
function fi_admin(){
    global $wpdb;
    $year=(int)substr(fi_now(),0,4);
    $first=fi_holidays($year);
    $second=fi_holidays($year+1);
    $holidays=($first??[])+($second??[]);
    $table=fi_table();
    $times=$wpdb->get_col("SELECT starts FROM $table ORDER BY starts");
    $months=array_unique(array_map(static fn($s)=>substr($s,0,7),$times));
    $view=isset($_GET['monat']) && is_string($_GET['monat']) ? sanitize_text_field(wp_unslash($_GET['monat'])) : '';
    if($view!=='anfragen' && !in_array($view,$months,true)){
        $view='';
        foreach($times as $time)if($time>fi_now()){$view=substr($time,0,7);break;}
        if(!$view)$view=$months?end($months):'anfragen';
    }
    $where=$view==='anfragen' ? "status <> 'frei'" : $wpdb->prepare("starts LIKE %s",$view.'-%');
    $rows=$wpdb->get_results("SELECT * FROM $table WHERE $where ORDER BY starts");
    $pending=(int)$wpdb->get_var("SELECT count(*) FROM $table WHERE status='offen'");
    ?>
    <div class="wrap"><h1>Shooting-Termine</h1>
    <?php if(isset($_GET['saved']))echo $_GET['saved']==='1'?'<p>Änderung gespeichert.</p>':'<p>Keine Änderung. Prüfe Datum, Uhrzeit oder Buchungsstatus.</p>';?>
    <?php if(isset($_GET['added'])):?>
        <div class="notice notice-success"><p><?=absint($_GET['added'])?> neue Testzeiten. Bestehende Termine und Buchungen blieben erhalten.</p></div>
    <?php endif;?>
    <h2>Termin freigeben · Schweizer Zeit</h2>
    <form action="<?=esc_url(admin_url('admin-post.php'))?>" method="post">
        <?php wp_nonce_field('fi_manage');?>
        <input type="hidden" name="action" value="fi_manage">
        <label>Datum <input id="fi-day" type="date" name="date" min="<?=esc_attr(substr(fi_now(),0,10))?>" required></label>
        <label>Uhrzeit <input type="time" name="time" required></label>
        <button class="button button-primary" name="operation" value="neu">Freigeben</button>
        <p id="fi-warning" role="status"></p>
    </form>
    <?php if(!$first||!$second)echo '<p>Feiertagsdaten teilweise nicht verfügbar. Bitte prüfe das Datum selbst.</p>';?>
    <script>
    (()=>{
        const days=<?=wp_json_encode($holidays,JSON_HEX_TAG)?>;
        const years=<?=wp_json_encode(array_keys(array_filter([$year=>$first,$year+1=>$second])))?>;
        document.querySelector('#fi-day').oninput=function(){
            const labels=days[this.value];
            const outside=this.value && !years.includes(Number(this.value.slice(0,4)));
            document.querySelector('#fi-warning').textContent=labels
                ? 'Achtung, Feiertag in der Schweiz: '+labels.join(', ')
                : outside?'Für dieses Jahr liegen keine Feiertagsdaten vor. Bitte prüfe das Datum selbst.':'';
        };
    })();
    </script>
    <details style="margin:1em 0">
        <summary style="cursor:pointer">Testjahr ergänzen</summary>
        <p>Legt für jeden zukünftigen Tag um 10.00 und 14.00 Uhr je eine Testzeit an, auch am Wochenende und an Feiertagen.
        Ein belegter oder freier Vor- bzw. Nachmittag bleibt unverändert. Entfernte Zeiten können wieder erscheinen. Es werden keine Mails verschickt.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('fi_manage'))?>">
            <input type="hidden" name="action" value="fi_manage">
            <label>Kalenderjahr <select name="year"><option><?=$year?></option><option><?=$year+1?></option></select></label>
            <button type="submit" class="button" name="operation" value="testjahr">Testzeiten ergänzen</button>
        </form>
    </details>
    <h2>Anfragen und Verfügbarkeit</h2>
    <form method="get" style="margin:0 0 1em">
        <input type="hidden" name="page" value="fi-termine">
        <label>Ansicht <select name="monat">
            <option value="anfragen" <?php selected($view,'anfragen');?>>Alle Buchungen (<?=$pending?> offen)</option>
            <?php foreach($months as $item):?>
                <option value="<?=esc_attr($item)?>" <?php selected($view,$item);?>><?=esc_html(wp_date('F Y',strtotime($item.'-01 12:00:00')))?></option>
            <?php endforeach;?>
        </select></label>
        <button class="button">Anzeigen</button>
        <a class="button" href="<?=esc_url(admin_url('admin.php?page=fi-termine&monat=anfragen'))?>">Alle Buchungen · <?=$pending?> offen</a>
    </form>
    <?php if(!$rows):?><p>Keine Einträge in dieser Ansicht.</p><?php endif;?>
    <table class="widefat striped"><thead><tr><th>Wann</th><th>Status</th><th>Kontakt</th><th>Wünsche</th><th>Verwalten</th></tr></thead><tbody>
    <?php foreach($rows as $r): $day=substr($r->starts,0,10);?>
    <tr><td><?=esc_html(fi_display($r->starts))?><br><?=esc_html(implode(', ',$holidays[$day]??[]))?></td>
    <td><?=esc_html($r->status)?><?=$r->mail_failed?'<br>Mailversand prüfen!':''?></td>
    <td><?=nl2br(esc_html(implode("\n",[$r->person,$r->email,$r->phone])))?></td>
    <td><?=nl2br(esc_html(implode("\n",[$r->offer,$r->mood,$r->notes])))?></td>
    <td><form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
    <input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('fi_manage'))?>">
    <input type="hidden" name="action" value="fi_manage">
    <input type="hidden" name="id" value="<?=(int)$r->id?>">
    <input type="hidden" name="monat" value="<?=esc_attr($view)?>">
    <input type="hidden" name="revision" value="<?=(int)$r->revision?>">
    <?php if($r->starts<fi_now()):?><button class="button" name="operation" value="löschen" onclick="return confirm('Vergangenen Termin mit allen Daten löschen?')">Daten löschen</button>
    <?php elseif($r->status==='frei'):?><button class="button" name="operation" value="entfernen">Entfernen</button>
    <?php else: if($r->status==='offen'):?><button class="button button-primary" name="operation" value="bestätigen">Bestätigen</button><?php endif;?>
    <button class="button" name="operation" value="absagen" onclick="return confirm('Absage senden, Daten löschen und Termin freigeben?')">Absagen</button>
    <?php endif;?></form></td></tr>
    <?php endforeach;?></tbody></table></div>
<?php }
