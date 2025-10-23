<?php
/*
Template Name: Enterprise Page
*/
?>

<?php get_header(); ?>
<section class="enterprise-content">
    <div class="enterprise-header">
        <div class="enterprise-profile"></div>
        <div class="employee-name"><?php the_field('nom'); ?>Pierre GALLIOT</div>
    </div>
    <div class="enterprise-body">
        <h2>En résumé</h2>
        <p>Fondée en 2013, Digital Insure est une entreprise française spécialisée dans la conception de plateformes technologiques dédiées au marché de l’assurance emprunteur et de la prévoyance. Grâce à une approche centrée sur la digitalisation et la simplification des parcours clients, Digital Insure facilite le travail des courtiers, des partenaires et des assurés.</p>
        <h2>Les points clés</h2>
        <div class="chip-container">
            <div class="chip">
                <h3>100+</h3>
                <h4>Collaborateurs</h4>
            </div>
            <div class="chip">
                <h3>2,5K+</h3>
                <h4>Courtiers</h4>
            </div>
            <div class="chip">
                <h3>10+</h3>
                <h4>Années d’XP</h4>
            </div>
            <div class="chip">
                <h3>1M+</h3>
                <h4>Clients assurés</h4>
            </div>
        </div>
    </div>
    <div class="fake-enterprise-header"></div>
    <div class="fake-enterprise-body"></div>
    <div class="fake-enterprise-header"></div>
    <div class="fake-enterprise-body"></div>
</section>
<?php get_footer(); ?>