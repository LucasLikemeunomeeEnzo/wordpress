<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="main-header">
    <div class="container-menu">
        <div class="logo-area">
            <?php 
            if (function_exists('the_custom_logo')) {
                the_custom_logo();
            }
            ?>
            <div class="site-title">
                <h1><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
            </div>
        </div>

        <nav class="main-nav">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary_menu',
                    'container' => false,
                    'fallback_cb' => false
                )
            );
            ?>
        </nav>
    </div>
</header>