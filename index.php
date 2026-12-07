<?php
/**
 * Fallback template. Temporary until front-page.php exists.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <p>Arena Wisata Theme aktif.</p>
    <?php wp_footer(); ?>
</body>

</html>