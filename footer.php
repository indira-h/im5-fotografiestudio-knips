<?php defined('ABSPATH') || exit; ?>
</main><footer class="wrap"><a class="brand" href="<?=fi_url()?>"><?php bloginfo('name');?></a>
<nav aria-label="Fusszeile">
<?php if(get_theme_mod('fi_contact'))fi_contact();
foreach(['instagram'=>'Instagram','social'=>'Social Media'] as $key=>$name)if($url=get_theme_mod('fi_'.$key))echo '<a href="'.esc_url($url).'">'.$name.'</a>';?>
<a href="<?=fi_url('impressum')?>">Impressum</a><a href="<?=fi_url('datenschutz')?>">Datenschutz</a>
</nav></footer><?php wp_footer();?></body></html>
