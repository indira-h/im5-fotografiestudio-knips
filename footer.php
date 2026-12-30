<?php defined('ABSPATH') || exit; ?>
</main>
<footer class="wrap">
    <a class="brand" href="<?=fi_url()?>"><?php bloginfo('name');?></a>
    <nav aria-label="Fusszeile">
        <?php $contact=sanitize_email(get_theme_mod('fi_contact','')); ?>
        <a href="<?=$contact?'mailto:'.esc_attr($contact):fi_url('termin')?>">Kontakt</a>
        <?php foreach(['instagram'=>'Instagram','social'=>'Social Media'] as $key=>$name):
            if($url=get_theme_mod('fi_'.$key)):?>
            <a href="<?=esc_url($url)?>"><?=$name?></a>
        <?php endif;endforeach;?>
        <a href="<?=fi_url('impressum')?>">Impressum</a>
        <a href="<?=fi_url('datenschutz')?>">Datenschutz</a>
    </nav>
</footer>
<?php wp_footer();?></body></html>
