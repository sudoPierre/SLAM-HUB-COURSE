<?php
// Redirige vers la page d'accueil définie dans WordPress
if (is_front_page() === false) {
    wp_redirect(home_url());
    exit;
}
get_header();
?>

