<?php
include locate_template('templates/variables/cta.php');

// ACF Hero
$hero_subtitle_1 = get_field('hero_subtitle_1') ?: 'Профессиональный клининг';
$hero_subtitle_2 = get_field('hero_subtitle_2') ?: 'В офисах, на складах';
$hero_subtitle_3 = get_field('hero_subtitle_3') ?: 'И на объектах после ремонта';
$hero_title_1 = get_field('hero_title_1') ?: 'Чистота бизнеса';
$hero_title_2 = get_field('hero_title_2') ?: 'начинается с нас';
$hero_image = get_field('hero_image') ?: get_template_directory_uri() . '/assets/HeroSection/hero-image.png';
?>

<section class="section section--hero">
  <div class="hero__row hero__row-top">
    <div class="hero__text">
      <div class="hero__subtitle-text">
        <span><?php echo $hero_subtitle_1; ?></span>
        <span><?php echo $hero_subtitle_2; ?></span>
        <span><?php echo $hero_subtitle_3; ?></span>
      </div>
      <h1 class="hero__title">
        <span><?php echo $hero_title_1; ?></span>
        <span><?php echo $hero_title_2; ?></span>
      </h1>
    </div>
    <a href="<?php echo esc_url($cta_link); ?>" class="hero__cta cta">
      <span><?php echo $cta_label_1 ?></span>
      <span><?php echo $cta_label_2 ?></span>
    </a>
  </div>
  <div class="hero__row hero__row-bottom">
    <div class="hero__image">
      <img loading="lazy" src="<?php echo esc_url($hero_image); ?>" alt="">
    </div>
  </div>
  <button class="hero__cta-mobile cta-mobile">
    <?php echo $cta_label_1 . " " . $cta_label_2 ?>
    <img src="<?php echo get_template_directory_uri() . '/assets/arrow_outward.svg' ?>" alt="">
  </button>
</section>