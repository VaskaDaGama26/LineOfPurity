<?php
$outsourcing_title = get_field('outsourcing_title') ?: 'Аутсорсинг персонала';

$outsourcing_default_list = [
    [
        'text' => ' Мы оперативно предоставляем услуги аутсорсинга, обеспечивая вас
                надежными кассирами, работниками торгового зала, грузчиками,
                уборщиками и фасовщиками в нужном объеме.'
    ],
    [
        'text' => 'С нашей помощью вы забудете о проблемах с поиском и оформлением
                сотрудников, оптимизируете свои затраты и повысите эффективность
                работы.'
    ],
    [
        'text' => ' Мы берем на себя подбор, обучение и управление персоналом, чтобы
                вы могли сосредоточиться на развитии своего бизнеса.'
    ],
];

$outsourcing_image = get_field('outsourcing_image') ?: get_template_directory_uri() . '/assets/OutsourcingSection/image 19.png';

?>

<section class="section section--outsourcing">
    <h2 class="outsourcing__heading__title section__heading__title">
        <span><?php echo $outsourcing_title ?></span>
    </h2>
    <div class="outsourcing__row">
        <ul class="outsourcing__list">
            <?php if (have_rows('outsourcing_list')) {
                while (have_rows('outsourcing_list')):
                    the_row();
                    ?>
                    <li class="outsourcing__item">
                        <?php echo get_sub_field('outsourcing_item_text') ?>
                    </li>
                    <?php
                endwhile;
            } else {
                foreach ($outsourcing_default_list as $item) {
                    ?>
                    <li class="outsourcing__item">
                        <?php echo $item['text'] ?>
                    </li>
                    <?php
                }
            }
            ?>
        </ul>
        <img loading="lazy" class="outsourcing__image" src="<?php echo esc_url($outsourcing_image) ?>" alt="" />
    </div>
</section>