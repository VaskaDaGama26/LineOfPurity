<?php
$contacts_mail = get_field('contacts_mail') ?: 'lineclean@mail.ru';
$contacts_phone = get_field('contacts_phone') ?: '+7 985 799-21-51';

$logo = get_field('logo') ?: get_template_directory_uri() . '/assets/logo.svg';

$default_menu = [
    ['title' => 'Услуги', 'link' => 'services'],
    ['title' => 'Компания', 'link' => 'advantages'],
    ['title' => 'Партнеры', 'link' => 'partners'],
    ['title' => 'Контакты', 'link' => 'contacts'],
];
?>