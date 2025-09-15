<?php

$advantages_section_badge = get_field('advantages_section_badge') ?: '[ НАШИ ПРЕИМУЩЕСТВА ]';
$advantages_heading_1 = get_field('advantages_heading_1') ?: "Мы ценим ваше время, поэтому";
$advantages_heading_2 = get_field('advantages_heading_2') ?: "делаем всё быстро и качественно";

$advantages_default_list = [
    ['span1' => 'Мы занимаемся', 'span2' => 'профессиональной', 'span3' => 'уборкой с 2003 года', 'image' => '/assets/AdvantagesSection/image1.png'],
    ['span1' => 'Профессиональное оборудование для', 'span2' => 'уборки, которое идеально подходит', 'span3' => 'для выполнения любых работ', 'image' => '/assets/AdvantagesSection/image2.png'],
    ['span1' => 'Территория оказания услуг охватывает большую', 'span2' => 'часть москвы и подмосковья, а также мы', 'span3' => 'работаем с рядом других регионов', 'image' => '/assets/AdvantagesSection/image3.png']
];

$advantages_video_label_1 = get_field('advantages_video_label_1') ?: ' Сегодня в компании работают более 14300 специалистов - профессионалов, обеспеченных фирменной одеждой, специальным набором оборудования,';
$advantages_video_label_2 = get_field('advantages_video_label_2') ?: 'а главное – искренним желанием доставить Вам удовольствие посредством высококачественной уборки Ваших помещений!';
$advantages_video = get_field('advantages_video') ?: get_template_directory_uri() . '/assets/AdvantagesSection/video.mp4'

    ?>

<section id="advantages" class="section section--advantages">
    <div class="advantages__heading section__heading">
        <span class="badge advantages__badge"><?php echo $advantages_section_badge ?></span>
        <h2 class="advantages__heading__title section__heading__title">
            <span><?php echo $advantages_heading_1 ?></span>
            <span><?php echo $advantages_heading_2 ?></span>
        </h2>
    </div>
    <div class="advantages__list-wrapper">
        <ul class="advantages__list">
            <?php if (have_rows('advantages_list')) {
                while (have_rows('advantages_list')):
                    the_row();
                    ?>
                    <li class="advantages__item">
                        <p>
                            <span><?php echo get_sub_field('advantages_item_span_1') ?></span>
                            <span><?php echo get_sub_field('advantages_item_span_2') ?></span>
                            <span><?php echo get_sub_field('advantages_item_span_3') ?></span>
                        </p>
                        <img src="<?php echo get_sub_field('advantages_item_image') ?>" alt="" />

                    </li>
                    <?php
                endwhile;
            } else {
                foreach ($advantages_default_list as $item) {
                    ?>
                    <li class="advantages__item">
                        <p>
                            <span><?php echo $item['span1'] ?></span>
                            <span><?php echo $item['span2'] ?></span>
                            <span><?php echo $item['span3'] ?></span>
                        </p>
                        <img src="<?php echo get_template_directory_uri() . $item['image'] ?>" alt="" />

                    </li>
                    <?php
                }
            }
            ?>


        </ul>
    </div>
    <div class="advantages__video">
        <p class="advantages__video-label">
            <span>
                <?php echo $advantages_video_label_1; ?>
            </span>
            <span>
                <?php echo $advantages_video_label_2; ?>
            </span>
        </p>
        <div class="advantages__video-wrapper">
            <video autoplay muted loop>
                <source src="<?php echo $advantages_video ?>" type="video/mp4" />
            </video>
        </div>
    </div>
</section>