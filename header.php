<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?>SLAM HUB</title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/header.css">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header>
        <div class="header-container">
            <div class="logo-container">
            </div>
            <div class="navigation-bar">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container' => false,
                    'menu_class' => 'menu',
                    'fallback_cb' => false
                ));
                ?>
            </div>
            <div class="connection-button">
            </div>
        </div>
    </header>