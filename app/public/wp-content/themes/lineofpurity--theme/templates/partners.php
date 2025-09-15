<?php
$partners_title_1 = get_field('partners_title_1') ?: 'Наши партнеры — те, кто верят ';
$partners_title_2 = get_field('partners_title_1') ?: 'в результат и долгосрочное сотрудничество';

$partners_section_badge = get_field('partners_section_badge') ?: '[ ПАРТНЕРЫ ]';

?>

<section id="partners" class="section section--partners">
    <div class="partners__heading section__heading">
        <span class="badge partners__badge"><?php echo $partners_section_badge ?></span>
        <h2 class="partners__heading__title section__heading__title">
            <span><?php echo $partners_title_1 ?></span>
            <span><?php echo $partners_title_2 ?></span>
        </h2>
    </div>
    <div aria-live="polite" class="partners__marquee">
        <div class="partners__marquee-inner"></div>
    </div>
</section>