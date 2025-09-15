<?php
include locate_template('templates/variables/globals.php');
$default_docs = [
    ['title' => 'Политика конфиденциальности', 'link' => ''],

];
?>

<footer class="footer">
    <div class="footer__inner">
        <div class="footer__row footer__row-top">
            <div class="footer__row-mobile">
                <img src="<?php echo $logo ?>" alt="" class="footer__logo logo" />

                <ul class="footer__nav-list">
                    <?php
                    if (have_rows('header_menu')) {
                        while (have_rows('header_menu')):
                            the_row();
                            ?>
                            <li class="footer__nav-item"><a
                                    href="#<?php echo the_sub_field('header_item_link') ?>"><?php echo the_sub_field('header_item_title') ?></a>
                            </li>
                            <?php
                        endwhile;
                    } else {
                        foreach ($default_menu as $item) {
                            ?>
                            <li class="footer__nav-item">
                                <a href="#<?php echo esc_attr($item['link']); ?>">
                                    <?php echo esc_html($item['title']); ?>
                                </a>
                            </li>
                            <?php
                        }
                    }
                    ?>
                </ul>
            </div>

            <div class="footer__contacts">
                <a href="tel:<?php echo $contacts_phone ?>"><?php echo $contacts_phone ?></a>
                <a href="mailto:<?php echo $contacts_mail ?>"><?php echo $contacts_mail ?></a>
            </div>
        </div>

        <hr size="1" class="footer__divider" />
        <div class="footer__row footer__row-bottom">
            <?php
            if (have_rows('footer_docs')) {
                while (have_rows('footer_docs')):
                    the_row();
                    ?>
                    <a href="#<?php echo the_sub_field('footer_doc_link') ?>"><?php echo the_sub_field('footer_doc_title') ?></a>
                    <?php
                endwhile;
            } else {
                foreach ($default_docs as $item) {
                    ?>
                    <li class="footer__nav-item">
                        <a href="#<?php echo esc_attr($item['link']); ?>">
                            <?php echo esc_html($item['title']); ?>
                        </a>
                    </li>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</footer>