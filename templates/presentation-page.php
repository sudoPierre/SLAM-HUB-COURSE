<?php
/*
Template Name: Presentation Page
*/
?>

<?php get_header(); ?>

<section class="profile-card">
  <div class="profile-header">
    <h2><?php the_field('nom'); ?>Pierre GALLIOT</h2>
    <div class="socials">
        <div class="social-links">
            <a href="https://www.reddit.com/user/sidofyana/" class="social-link reddit"></a>
            <a href="https://www.linkedin.com/in/pierre-galliot-589699198/" class="social-link linkedin"></a>
            <a href="https://github.com/sudoPierre" class="social-link github"></a>
        </div>
        <a href="http://the-best-website.pierre-qui-roule.fr/wp-content/uploads/2025/10/CV-2025.pdf" download class="cv-button">Télecharger le CV</a>
    </div>
  </div>

  <div class="profile-body">
    <div class="profile-image-container">
        <div class="profile-image" >
            <div class="inner-image"></div>
        </div>
    </div>
    <div class="skills">
      <div class="skill">
        <span><?php the_field('skill_1_nom'); ?>DevOps & Cloud</span>
        <div class="progress"><div class="bar" style="width:<?php the_field('skill_1_pourcent'); ?>75%"><?php the_field('skill_1_pourcent'); ?>75%</div></div>
      </div>
      <div class="skill">
        <span><?php the_field('skill_1_nom'); ?>Développement</span>
        <div class="progress"><div class="bar" style="width:<?php the_field('skill_1_pourcent'); ?>80%"><?php the_field('skill_1_pourcent'); ?>80%</div></div>
      </div>
      <div class="skill">
        <span><?php the_field('skill_1_nom'); ?>Réseaux</span>
        <div class="progress"><div class="bar" style="width:<?php the_field('skill_1_pourcent'); ?>85%"><?php the_field('skill_1_pourcent'); ?>85%</div></div>
      </div>
      <!-- tu peux répéter pour plusieurs skills -->
    </div>
  </div>
  <div class="fake-header"></div>
  <div class="fake-body"></div>
  <div class="fake-header"></div>
  <div class="fake-body"></div>
</section>

<?php get_footer(); ?>