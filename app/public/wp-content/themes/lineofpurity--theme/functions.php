<?php
// Настройка темы
function lineofpurity_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'main' => __('Main Menu', 'lineofpurity-theme'),
    ));
}
add_action('after_setup_theme', 'lineofpurity_setup');

// Подключение стилей и скриптов
function lineofpurity_assets()
{
    // Стили
    wp_enqueue_style('lineofpurity-normalize', get_template_directory_uri() . '/assets/css/normalize.css');
    wp_enqueue_style('lineofpurity-fonts', get_template_directory_uri() . '/assets/css/fonts.css');
    wp_enqueue_style('lineofpurity-colors', get_template_directory_uri() . '/assets/css/colors.css');
    wp_enqueue_style('lineofpurity-global', get_template_directory_uri() . '/assets/css/global.css');
    wp_enqueue_style('lineofpurity-components', get_template_directory_uri() . '/assets/css/components.css');

    // Скрипты
    wp_enqueue_script('jquery');
    wp_enqueue_script('lineofpurity-services', get_template_directory_uri() . '/assets/js/servicesAccordion.js', array('jquery'), null, true);
    wp_enqueue_script('lineofpurity-mobilemenu', get_template_directory_uri() . '/assets/js/mobileMenu.js', array('jquery'), null, true);

    // Marquee Images
    wp_enqueue_script(
        'lineofpurity-marquee',
        get_template_directory_uri() . '/assets/js/marquee.js',
        array('jquery'),
        null,
        true
    );
    wp_localize_script('lineofpurity-marquee', 'lineofpurity_theme', array(
        'assets' => get_template_directory_uri() . '/assets'
    ));
}
add_action('wp_enqueue_scripts', 'lineofpurity_assets');

// Services Table
function lineofpurity_create_services_table()
{
    global $wpdb;

    $table_name = $wpdb->prefix . 'services'; // wp_services
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        title varchar(255) NOT NULL,
        image_path varchar(255) NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_setup_theme', 'lineofpurity_create_services_table');
