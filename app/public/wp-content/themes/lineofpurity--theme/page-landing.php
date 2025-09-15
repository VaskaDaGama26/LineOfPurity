<?php
/* Template Name: Landing Page */
get_header();
?>

<?php get_template_part('templates/header') ?>

<main>
    <?php get_template_part('templates/hero') ?>
    <?php get_template_part('templates/services') ?>
    <?php get_template_part('templates/advantages') ?>
    <?php get_template_part('templates/outsourcing') ?>
    <?php get_template_part('templates/partners') ?>
    <?php get_template_part('templates/contacts') ?>
</main>

<?php get_template_part('templates/footer') ?>

<?php get_footer(); ?>