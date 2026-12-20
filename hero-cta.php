<?php
/**
 * Title: Hero z wezwaniem do działania
 * Slug: mojafirma/hero-cta
 * Categories: featured, banner
 * Description: Sekcja otwierająca: nagłówek H1, korzyść i przycisk CTA.
 */
$cta = esc_html__( 'Umów serwis', 'mojafirma' );
?>
<!-- wp:group {"tagName":"section","align":"full","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Twój rower gotowy w 24 h', 'mojafirma' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Naprawiamy i wypożyczamy rowery szybko i uczciwie.', 'mojafirma' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"url":"/kontakt/"} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/kontakt/"><?php echo $cta; ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</section>
<!-- /wp:group -->