<?php
include locate_template('templates/variables/cta.php');
include locate_template('templates/variables/globals.php');

$contacts_subtitle_1 = get_field('contacts_subtitle_1') ?: 'Нужна консультация?';
$contacts_subtitle_2 = get_field('contacts_subtitle_2') ?: 'Напишите нам — ответим';
$contacts_subtitle_3 = get_field('contacts_subtitle_3') ?: 'в ближайшее время';

$contacts_section_badge = get_field('contacts_section_badge') ?: '[ КОНТАКТЫ ]';

$contacts_phone_badge = get_field('contacts_phone_badge') ?: '[ НОМЕР ТЕЛЕФОНА ]';
$contacts_email_badge = get_field('contacts_email_badge') ?: '[ ЭЛЕКТРОННАЯ ПОЧТА ]';
?>

<section id="contacts" class="section section--contacts">
    <div class="contacts__heading section__heading">
        <span class="badge contacts__badge"><?php echo $contacts_section_badge ?></span>
        <h2 class="contacts__heading__title section__heading__title">
            <span><?php echo $contacts_subtitle_1 ?></span>
            <span><?php echo $contacts_subtitle_2 ?></span>
            <span><?php echo $contacts_subtitle_3 ?></span>
        </h2>
    </div>
    <div class="contacts__row-bottom">
        <address class="contacts__content">
            <div class="contacts__contact">
                <span class="badge contact__badge"><?php echo $contacts_phone_badge ?></span>
                <a href="tel:<?php echo $contacts_phone ?>"><?php echo $contacts_phone ?></a>
            </div>
            <div class="contacts__contact">
                <span class="badge contact__badge"><?php echo $contacts_email_badge ?></span>
                <a href="mailto:<?php echo $contacts_mail ?>"><?php echo $contacts_mail ?></a>
            </div>
            <button class="hero__cta-mobile cta-mobile">
                <?php echo $cta_label_1 . " " . $cta_label_2 ?>
                <img src="<?php echo get_template_directory_uri() . '/assets/arrow_outward.svg' ?>" alt="">
            </button>
        </address>

        <a href="<?php echo esc_url($cta_link); ?>" class="hero__cta cta">
            <span><?php echo $cta_label_1 ?></span>
            <span><?php echo $cta_label_2 ?></span>
        </a>
    </div>
</section>