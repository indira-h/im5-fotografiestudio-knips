<?php defined('ABSPATH') || exit; ?>
</main>
<footer class="wrap">
    <div><a class="brand" href="<?=fi_url()?>"><?php bloginfo('name');?></a>
        <?php if((is_front_page() && is_file(__DIR__.'/knips-titel.webp')) || (is_page(fi_page('look')) && is_file(__DIR__.'/knips-23.webp'))):?>
            <a class="link magnif" href="https://www.magnific.com">Designed by Magnific</a>
        <?php endif;?>
    </div>
    <nav aria-label="Fusszeile">
        <a href="<?=fi_url('kontakt')?>">Kontakt</a>
        <?php foreach(['instagram'=>'Instagram','social'=>'Social Media'] as $key=>$name):
            if($url=get_theme_mod('fi_'.$key)):?>
            <a href="<?=esc_url($url)?>"><?=$name?></a>
        <?php endif;endforeach;?>
        <a href="<?=fi_url('impressum')?>">Impressum</a>
        <a href="<?=fi_url('datenschutz')?>">Datenschutz</a>
    </nav>
</footer>
<?php wp_footer();?></body></html>
