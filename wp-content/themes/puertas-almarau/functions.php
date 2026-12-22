<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
// Títulos de pestaña correctos aunque la página se creara con el slug como título.
add_filter('document_title_parts', function ($parts) {
    $titulos = [
        'puertas-interiores' => 'Puertas interiores',
        'puertas-blindadas' => 'Puertas blindadas',
        'puertas-acorazadas' => 'Puertas acorazadas',
        'aviso-legal' => 'Aviso legal',
        'politica-privacidad' => 'Política de privacidad',
        'politica-de-privacidad' => 'Política de privacidad',
        'politica-de-cookies' => 'Política de cookies',
    ];
    if (is_front_page()) {
        $parts = ['title' => 'Puertas interiores, blindadas y acorazadas', 'site' => 'Puertas Almarau'];
    } elseif (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if (isset($titulos[$slug])) {
            $parts['title'] = $titulos[$slug];
            $parts['site'] = 'Puertas Almarau';
        }
    }
    return $parts;
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('puertas-almarau', get_stylesheet_uri(), [], '1.1.0');
});
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('almarau_contacto', ['title' => 'Puertas Almarau: contacto', 'priority' => 30]);
    $wp_customize->add_setting('almarau_whatsapp', ['default' => '34747028557', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('almarau_whatsapp', ['label' => 'WhatsApp (prefijo país + número, solo dígitos)', 'section' => 'almarau_contacto', 'type' => 'text']);
    $wp_customize->add_setting('almarau_zona', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting('almarau_trustindex', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('almarau_trustindex', ['label' => 'Shortcode de reseñas Trustindex (ej.: [trustindex no-registration=google])', 'section' => 'almarau_contacto', 'type' => 'text']);
    $wp_customize->add_control('almarau_zona', ['label' => 'Zona de trabajo (ej.: Barcelona y alrededores)', 'section' => 'almarau_contacto', 'type' => 'text']);
});
add_action('wp_head', function () {
    $desc = 'Instalación de puertas interiores, blindadas y acorazadas. Medición, presupuesto claro e instalación cuidada.';
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:title" content="Puertas Almarau">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
});

add_action('admin_post_almarau_presupuesto', 'almarau_presupuesto');
add_action('admin_post_nopriv_almarau_presupuesto', 'almarau_presupuesto');
function almarau_presupuesto() {
    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'almarau_presupuesto')) {
        wp_die('Solicitud no válida.');
    }
    $nombre = sanitize_text_field(wp_unslash($_POST['nombre'] ?? ''));
    $telefono = sanitize_text_field(wp_unslash($_POST['telefono'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $tipo = sanitize_text_field(wp_unslash($_POST['tipo_puerta'] ?? ''));
    $cantidad = absint($_POST['cantidad_interiores'] ?? 0);
    if ($tipo === 'Puertas interiores' && $cantidad) { $tipo .= ' (' . $cantidad . ')'; }
    $municipio = sanitize_text_field(wp_unslash($_POST['municipio'] ?? ''));
    $direccion = sanitize_text_field(wp_unslash($_POST['direccion'] ?? ''));
    $mensaje = sanitize_textarea_field(wp_unslash($_POST['mensaje'] ?? ''));
    $tipos_validos = ['Puertas interiores', 'Puerta blindada', 'Puerta acorazada', 'No lo sé, necesito asesoramiento'];
    $tipo_base = sanitize_text_field(wp_unslash($_POST['tipo_puerta'] ?? ''));
    if ($nombre === '' || $telefono === '' || $municipio === '' || !in_array($tipo_base, $tipos_validos, true)
        || ($tipo_base === 'Puertas interiores' && $cantidad < 1) || empty($_POST['privacidad'])) {
        wp_safe_redirect(home_url('/?presupuesto=error#contacto'));
        exit;
    }
    $cuerpo = "Nueva solicitud de presupuesto desde la web\n\nNombre: $nombre\nTeléfono: $telefono\nEmail: $email\nTipo de puerta: $tipo\nMunicipio: $municipio\nDirección: $direccion\n\nMensaje:\n$mensaje";
    $enviado = wp_mail(get_option('admin_email'), 'Presupuesto web: ' . $tipo . ' - ' . $nombre, $cuerpo, $email ? ['Reply-To: ' . $email] : []);
    wp_safe_redirect(home_url('/?presupuesto=' . ($enviado ? 'ok' : 'error') . '#contacto'));
    exit;
}
