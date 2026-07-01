<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAFAF8">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-bg text-ink font-body antialiased' ); ?>>
<?php wp_body_open(); ?>

<?php
    $name = ds_get( 'ds_full_name', get_bloginfo('name') );
    $name_parts = explode( ' ', trim( $name ) );
    $initials = '';
    foreach ( array_slice( $name_parts, 0, 2 ) as $p ) $initials .= strtoupper( $p[0] ?? '' );
?>

<!-- ===================== HEADER / NAV ===================== -->
<header id="site-header" class="fixed top-0 left-0 right-0 z-50 py-4">
    <div class="max-w-6xl mx-auto px-6">
        <nav class="flex items-center justify-between" aria-label="<?php esc_attr_e( 'Primary Navigation', 'devstack' ); ?>">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-lg bg-ink flex items-center justify-center font-mono font-semibold text-xs text-bg flex-shrink-0">
                    <?php echo esc_html( $initials ?: 'DS' ); ?>
                </span>
                <span class="font-display font-semibold text-base text-ink">
                    <?php echo esc_html( $name_parts[0] ?? '' ); ?><?php if ( count($name_parts) > 1 ) : ?><span class="text-accent">.<?php echo esc_html( strtolower($name_parts[1]) ); ?></span><?php endif; ?>
                </span>
            </a>

            <!-- Desktop nav -->
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'hidden md:flex items-center gap-8',
                'fallback_cb'    => 'devstack_default_nav',
                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'link_before'    => '<span class="ds-navlink text-sm font-medium text-inkmuted hover:text-ink transition-colors">',
                'link_after'     => '</span>',
            ] );
            ?>

            <div class="flex items-center gap-3">
                <?php $email = ds_get( 'ds_email', '#' ); ?>
                <a href="<?php echo is_email($email) ? 'mailto:' . antispambot($email) : esc_url($email); ?>"
                   class="hidden sm:inline-flex items-center gap-2 bg-ink text-bg text-sm font-medium px-4 py-2 rounded-lg hover:bg-accent transition-colors">
                    <?php echo ds_icon('send', 'w-3.5 h-3.5'); ?>
                    <?php esc_html_e( "Let's talk", 'devstack' ); ?>
                </a>

                <!-- Mobile toggle -->
                <button id="mobile-nav-toggle" class="md:hidden p-2 text-ink" aria-label="<?php esc_attr_e('Toggle navigation', 'devstack'); ?>" aria-expanded="false">
                    <?php echo ds_icon('menu', 'w-6 h-6'); ?>
                </button>
            </div>

        </nav>
    </div>
</header>

<!-- Mobile nav drawer -->
<div id="mobile-nav" class="fixed inset-0 z-50 bg-bg md:hidden flex flex-col">
    <div class="flex items-center justify-between px-6 py-4 border-b border-border">
        <span class="font-display font-semibold"><?php echo esc_html($name_parts[0] ?? 'Menu'); ?></span>
        <button id="mobile-nav-close" class="p-2 text-ink" aria-label="<?php esc_attr_e('Close menu', 'devstack'); ?>">
            <?php echo ds_icon('close', 'w-6 h-6'); ?>
        </button>
    </div>
    <nav class="flex-1 flex flex-col items-start justify-center gap-2 px-8">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'flex flex-col gap-1 w-full',
            'fallback_cb'    => 'devstack_default_nav_mobile',
            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'link_before'    => '<span class="block py-3 text-2xl font-display font-medium text-ink">',
            'link_after'     => '</span>',
        ] );
        ?>
    </nav>
</div>

<main id="main" class="pt-20">
<?php

function devstack_default_nav() {
    $links = [ '#about' => 'About', '#skills' => 'Skills', '#projects' => 'Projects', '#experience' => 'Experience', '#blog' => 'Writing', '#contact' => 'Contact' ];
    echo '<ul class="hidden md:flex items-center gap-8">';
    foreach ( $links as $href => $label ) {
        echo '<li><a href="' . esc_attr($href) . '"><span class="ds-navlink text-sm font-medium text-inkmuted hover:text-ink transition-colors">' . esc_html($label) . '</span></a></li>';
    }
    echo '</ul>';
}

function devstack_default_nav_mobile() {
    $links = [ '#about' => 'About', '#skills' => 'Skills', '#projects' => 'Projects', '#experience' => 'Experience', '#blog' => 'Writing', '#contact' => 'Contact' ];
    echo '<ul class="flex flex-col gap-1 w-full">';
    foreach ( $links as $href => $label ) {
        echo '<li><a href="' . esc_attr($href) . '"><span class="block py-3 text-2xl font-display font-medium text-ink">' . esc_html($label) . '</span></a></li>';
    }
    echo '</ul>';
}
