<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('puertas-almarau', get_stylesheet_uri(), [], '1.1.0');
});
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('almarau_contacto', ['title' => 'Puertas Almarau: contacto', 'priority' => 30]);
    $wp_customize->add_setting('almarau_whatsapp', ['default' => '34600000000', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('almarau_whatsapp', ['label' => 'WhatsApp (prefijo país + número, solo dígitos)', 'section' => 'almarau_contacto', 'type' => 'text']);
    $wp_customize->add_setting('almarau_zona', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('almarau_zona', ['label' => 'Zona de trabajo (ej.: Barcelona y alrededores)', 'section' => 'almarau_contacto', 'type' => 'text']);
});
add_action('wp_head', function () {
    $desc = 'Instalación de puertas interiores, blindadas y acorazadas. Medición, presupuesto claro e instalación cuidada.';
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:title" content="Puertas Almarau">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
});
