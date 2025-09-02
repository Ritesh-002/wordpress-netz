<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('home-page-body'); ?>>
    <header class="home-header">
        <div class="container">
            <!-- Site Logo / Title -->
            <div class="site-branding">
                <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
                <?php else : ?>
                <h1 class="site-title"><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
                <p class="site-description"><?php bloginfo('description'); ?></p>
                <?php endif; ?>
            </div>

            <!-- Navigation -->
            <nav class="home-nav">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-list',
                    'fallback_cb'    => false
                ) );
                ?>
            </nav>

            <!-- Auth / Login Button -->
            <div class="auth-buttons">
                <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="btn logout">Logout</a>
                <?php else : ?>
                <a href="<?php echo site_url('/auth-page'); ?>" class="btn login">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
