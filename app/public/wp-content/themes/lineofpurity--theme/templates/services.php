<?php
global $wpdb;
$table_name = $wpdb->prefix . 'services';
$services = $wpdb->get_results("SELECT * FROM $table_name");

// Подключаем CTA переменные
include locate_template('templates/variables/cta.php');
?>

<section id="services" class="section section--services">
    <div class="services__accordion">
        <?php if ($services): ?>
            <?php foreach ($services as $service):
                // Уникальный латинский ID
                $panel_id = 'service-' . $service->id;
                ?>
                <div class="services__accordion-item">
                    <div class="services__button-wrapper">
                        <button class="services__accordion-header" aria-expanded="false"
                            aria-controls="<?php echo esc_attr($panel_id); ?>">
                            <?php echo esc_html($service->title); ?>
                        </button>
                    </div>

                    <div id="<?php echo esc_attr($panel_id); ?>" class="services__accordion-panel">
                        <hr class="services__accordion-header-underline" />
                        <img class="services__accordion-panel-image"
                            src="<?php echo esc_url(get_template_directory_uri() . $service->image_path); ?>"
                            alt="<?php echo esc_attr($service->title); ?>" />

                        <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                            <span><?php echo esc_html($cta_label_1); ?></span>
                            <span><?php echo esc_html($cta_label_2); ?></span>
                        </a>

                        <button class="hero__cta-mobile cta-mobile">
                            <?php echo $cta_label_1 . " " . $cta_label_2 ?>
                            <img src="<?php echo get_template_directory_uri() . '/assets/arrow_outward.svg' ?>" alt="">
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>


<!-- 
<div class="services__accordion-item">
            <div class="services__button-wrapper">
                <button class="services__accordion-header" aria-expanded="false" aria-controls="moika-fasadov">
                    мойка фасадов
                </button>
            </div>

            <div id="moika-fasadov" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/moika-fasadov.png" alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div>

        <div class="services__accordion-item">
            <div class="services__button-wrapper">
                <button class="services__accordion-header" aria-expanded="false" aria-controls="uborka-territoriy">
                    уборка территорий
                </button>
            </div>
            <div id="uborka-territoriy" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/uborka-territoriy.png"
                    alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div>

        <div class="services__accordion-item">
            <div class="services__button-wrapper">
                <button class="services__accordion-header" aria-expanded="false" aria-controls="vyvoz-snega">
                    вывоз снега
                </button>
            </div>
            <div id="vyvoz-snega" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/vyvoz-snega.png" alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div>

        <div class="services__accordion-item">
            <div class="services__button-wrapper">
                <div class="services__button-wrapper">
                    <button class="services__accordion-header" aria-expanded="false" aria-controls="uborka-skladov">
                        уборка складов
                    </button>
                </div>
            </div>
            <div id="uborka-skladov" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/uborka-skladov.png"
                    alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div>

        <div class="services__accordion-item">
            <div class="services__button-wrapper">
                <button class="services__accordion-header" aria-expanded="false" aria-controls="uborka-ofisov">
                    уборка офисов
                </button>
            </div>
            <div id="uborka-ofisov" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/uborka-ofisov.png" alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div>

        <div class="services__accordion-item">
            <div class="services__button-wrapper">
                <button class="services__accordion-header" aria-expanded="false" aria-controls="outstuffing-personala">
                    аутстаффинг персонала
                </button>
            </div>
            <div id="outstuffing-personala" class="services__accordion-panel">
                <hr class="services__accordion-header-underline" />
                <img class="services__accordion-panel-image"
                    src="<?php echo get_template_directory_uri(); ?>/assets/ServicesSection/outstuffing-personala.png"
                    alt="" />
                <a href="<?php echo esc_url($cta_link); ?>" class="services__cta cta">
                    <span><?php echo $cta_label_1 ?></span>
                    <span><?php echo $cta_label_2 ?></span>
                </a>
                <button class="services__cta-mobile cta-mobile">
                    Оставить заявку
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/arrow_outward.svg" alt="" />
                </button>
            </div>
        </div> -->