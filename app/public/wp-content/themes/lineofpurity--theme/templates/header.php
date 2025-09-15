<?php
include locate_template('templates/variables/globals.php');

$header_item = get_field('header_item');
?>

<header class="header">
    <img src="<?php echo esc_url($logo); ?>" alt="" class="header__logo logo" />
    <div class="header__menu-mobile">
        <nav class="header__nav">
            <ul class="header__nav-list">
                <?php
                if (have_rows('header_menu')) {
                    while (have_rows('header_menu')):
                        the_row();
                        ?>
                        <li class="header__nav-item"><a
                                href="#<?php echo the_sub_field('header_item_link') ?>"><?php echo the_sub_field('header_item_title') ?></a>
                        </li>
                        <?php
                    endwhile;
                } else {
                    foreach ($default_menu as $item) {
                        ?>
                        <li class="header__nav-item">
                            <a href="#<?php echo esc_attr($item['link']); ?>">
                                <?php echo esc_html($item['title']); ?>
                            </a>
                        </li>
                        <?php
                    }
                }
                ?>
            </ul>
        </nav>
        <address class="header__contacts">
            <a href="tel:<?php echo $contacts_phone ?>"><?php echo $contacts_phone ?></a>
        </address>
    </div>
    <button class="header__menu-button">
        <img src="<?php echo get_template_directory_uri() . '/assets/Header/burger-menu.svg' ?>" alt="" />
    </button>
</header>