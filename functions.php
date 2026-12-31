<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/termine.php';
require_once __DIR__.'/looks.php';
require_once __DIR__.'/fotos.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['flex-width'=>true,'flex-height'=>true]);
    add_theme_support('html5',['gallery','caption','style','script']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('fotografie',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('fotografie',get_theme_file_uri('studio.js'),[],filemtime(__DIR__.'/studio.js'),true);
});
function fi_types() {
    foreach (['welt'=>['Welten','Welt'],'gefuehl'=>['Gefühle','Gefühl'],'serie'=>['Bildserien','Bildserie'],'angebot'=>['Angebote','Angebot']] as $type=>$label) {
        register_post_type('fi_'.$type,[
            'labels'=>['name'=>$label[0],'singular_name'=>$label[1],'add_new_item'=>$label[1].' hinzufügen'],
            'public'=>$type==='serie','show_ui'=>true,'show_in_rest'=>true,'rewrite'=>['slug'=>$type],
            'supports'=>['title','editor','thumbnail','excerpt','page-attributes','revisions'],
            'menu_icon'=>'dashicons-camera-alt'
        ]);
    }
    register_taxonomy('fi_genre','fi_serie',['label'=>'Kategorien','hierarchical'=>true,'public'=>false,'show_ui'=>true,'show_in_rest'=>true,'show_admin_column'=>true]);
}
add_action('init','fi_types');
function fi_items($type) {
    return get_posts(['post_type'=>'fi_'.$type,'numberposts'=>-1,'orderby'=>['menu_order'=>'ASC','ID'=>'ASC'],'post_status'=>'publish']);
}
function fi_page($key) { return (int)(get_option('fi_pages',[])[$key]??0); }
function fi_url($key='', $args=[]) {
    $url=$key && fi_page($key) ? get_permalink(fi_page($key)) : home_url('/');
    return esc_url(add_query_arg($args,$url));
}
function fi_text($p) {return wp_strip_all_tags(strip_shortcodes($p->post_content));}
function fi_image($p,$alt='',$class='',$priority=false,$fallback='') {
    $id=is_object($p)?$p->ID:0;
    $file=$id ? get_post_meta($id,'_fi_image',true) : $p;
    $file=$file?:$fallback;
    if($id && has_post_thumbnail($id)){
        return get_the_post_thumbnail($id,$priority?'full':'large',['class'=>$class,'loading'=>$priority?'eager':'lazy']);
    }
    if($id && $p->post_type==='fi_welt'){
        $key=get_post_meta($id,'_fi_key',true).'1';
        if(isset(fi_photos()[$key]))return fi_photo($key,$class,$priority);
    }
    if($id && $p->post_type==='fi_angebot' && in_array($file,['natur','krone'],true)){
        return fi_photo($file==='natur'?'34':'stark2',$class,$priority);
    }
    if($id && $p->post_type==='fi_serie'){
        $key=fi_series_photo($p,$class==='teaser',$class==='cover');
        if($key){
            // Die letzten zwei Titelbilder sind im Bildverzeichnis dem Desktop vorbehalten.
            $mobile=['28'=>'stark1','mutig2'=>'mutig1'][$key]??'';
            if($mobile){
                $src=esc_url(get_theme_file_uri('knips-'.$mobile.'.webp'));
                $photo=fi_photo($key,$class,$priority,$mobile==='stark1'?'Porträt einer Frau in Schwarz':'Porträt einer Frau in warmem Rot');
                return '<picture class="series-art"><source media="(max-width: 720px)" srcset="'.$src.'">'.$photo.'</picture>';
            }
            return fi_photo($key,$class,$priority);
        }
    }
    if(!$file)return '';
    // Zusätzliche Motive nur für die mitgelieferten Beispiele. Beitragsbilder haben Vorrang.
    if($id && $p->post_type==='fi_serie'){
        $file=['natur'=>'sonne','zart'=>'glas'][$file]??$file;
    }elseif($id && $p->post_type==='fi_angebot' && $file==='natur'){
        $file='blick';
    }
    $labels=[
        'abend'=>'Eine Frau im Profil vor dem letzten Abendlicht über dem Meer',
        'kamera'=>'Eine Fotografin schaut durch den Sucher ihrer Kamera',
        'sonne'=>'Porträt mit geschlossenen Augen im warmen Gegenlicht',
        'blick'=>'Eine Frau blickt über die Schulter in die Kamera',
        'glas'=>'Silhouette und Hand hinter einer regennassen Glasscheibe',
        'licht'=>'Im Gegenlicht fällt einer lächelnden Frau das Haar ins Gesicht','fantasy'=>'Porträt im Wald mit einem Kostüm aus Herbstblättern','krone'=>'Porträt mit goldener Krone und schwarzem Schleier','zart'=>'Gesicht hinter zarter rosafarbener Spitze','natur'=>'Vom Wind bewegtes Haar im Abendlicht','stark'=>'Schwarzweisses Porträt in Doppelbelichtung','glamour'=>'Rotes Kleid auf einer Treppe im Halbdunkel','gras'=>'Porträt im Gras mit Lichterkette','see'=>'Porträt am See','detail'=>'Geschlossene Augen und Sommersprossen'];
    return sprintf('<img class="%s" src="%s" alt="%s" %s>',esc_attr($class),esc_url(get_theme_file_uri($file.($file==='licht'?'.jpg':'.avif'))),esc_attr($alt?:($labels[$file]??'')),$priority?'fetchpriority="high"':'loading="lazy"');
}
function fi_make($type,$name,$text,$order,$image=''){
    $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_status'=>'publish','post_title'=>$name,'post_content'=>$text,'menu_order'=>$order]));
    if ($image && $id) update_post_meta($id,'_fi_image',$image);
    return $id;
}
// Einmalige Startinhalte. Bestehende Seiten, Optionen und fremde Beiträge bleiben erhalten.
add_action('after_switch_theme',function(){
    fi_schema();
    if(get_option('fi_pages'))return;
    $pages=[];
    foreach(['start'=>'Start','portfolio'=>'Portfolio','angebote'=>'Angebote','ich'=>'Über mich','look'=>'Look-Finder','termin'=>'Termin buchen','impressum'=>'Impressum','datenschutz'=>'Datenschutz'] as $key=>$name){
        $copy=[
            'start'=>'Nicht perfekt, sondern echt.<br>So fotografiere ich dich.',
            'ich'=>'Ich bin Indira. Am liebsten fotografiere ich die kleinen Momente zwischen zwei Posen. Wenn du den Blick abwendest, kurz lachst oder für einen Moment vergisst, dass da eine Kamera ist.',
            'impressum'=>'Fotografie Indira ist ein Studienprojekt im Modul Interaktive Medien V an der Fachhochschule Graubünden. Die Bilder sind lizenzierte Beispiele. Die Bildnachweise findest du unten.',
            'datenschutz'=>'Wenn du einen Termin anfragst, werden dein Name, deine E-Mail-Adresse, der gewählte Termin und das Angebot in der Website-Datenbank gespeichert. Telefon, Look und Wünsche sind freiwillig. Deine Angaben dienen der Planung und der Kontaktaufnahme. Die Website verschickt eine Bestätigung per E-Mail.\n\nDeine Auswahl im Look-Finder bleibt bis zum Absenden im aktuellen Browser-Tab. Zum Schutz vor Spam wird kurzzeitig eine pseudonymisierte Kennung verwendet. Die Feiertagsabfrage über OpenHolidays enthält keine Buchungsdaten.\n\nFür Auskunft, Berichtigung oder Löschung kannst du dich direkt an das Studio wenden.'
        ];
        $pages[$key]=fi_make('page',$name,str_replace('\\n',"\n",$copy[$key]??''),count($pages));
    }
    add_option('fi_pages',$pages);
    fi_knips(true);
    flush_rewrite_rules(false);
});
add_action('customize_register',function($wp){
    $wp->add_section('fi_studio',['title'=>'Fotografie · Studio']);
    foreach(['contact'=>'Öffentliche Kontaktadresse','instagram'=>'Instagram','social'=>'Weiteres Profil','headline'=>'Starttitel'] as $k=>$label){
        $clean=match($k){'contact'=>'sanitize_email','headline'=>'sanitize_text_field',default=>'esc_url_raw'};
        $wp->add_setting('fi_'.$k,['sanitize_callback'=>$clean]);
        $wp->add_control('fi_'.$k,['label'=>$label,'section'=>'fi_studio']);
    }
});
add_action('add_meta_boxes',function(){
    add_meta_box('fi_data','Shooting',function($p){
        wp_nonce_field('fi_meta','fi_meta_nonce');
        if($p->post_type==='fi_welt'){
            echo '<label>Empfohlenes Angebot <select name="fi_offer">';
            foreach(fi_items('angebot') as $a)echo '<option value="'.$a->ID.'" '.selected($a->ID,get_post_meta($p->ID,'_fi_offer',true),false).'>'.esc_html($a->post_title).'</option>';
            echo '</select></label><p>Der Textauszug erscheint unter dem Bild. Der Inhalt erklärt den Look.</p>';
        }else foreach(['duration'=>'Dauer','price'=>'Preis'] as $key=>$label)echo '<p><label>'.$label.' <input name="fi_'.$key.'" value="'.esc_attr(get_post_meta($p->ID,'_fi_'.$key,true)).'" placeholder="folgt"></label></p>';
    },['fi_welt','fi_angebot']);
});
add_action('save_post',function($id){
    if(!isset($_POST['fi_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fi_meta_nonce'])),'fi_meta') || !current_user_can('edit_post',$id) || wp_is_post_revision($id))return;
    foreach(['offer','duration','price'] as $k)if(isset($_POST['fi_'.$k]))update_post_meta($id,'_fi_'.$k,sanitize_text_field(wp_unslash($_POST['fi_'.$k])));
});
function fi_contact(){
    $email=get_theme_mod('fi_contact');
    if(is_email($email))echo '<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>';
    else echo '<a href="'.fi_url('kontakt').'">Kontakt</a>';
}
