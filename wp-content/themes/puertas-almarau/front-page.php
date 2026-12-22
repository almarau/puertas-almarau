<?php
get_header();
$wa_num = preg_replace('/\D+/', '', get_theme_mod('almarau_whatsapp', '34747028557'));
$wa = 'https://wa.me/' . $wa_num . '?text=' . urlencode('Hola, quiero presupuesto para una puerta.');
$zona = get_theme_mod('almarau_zona', '');
$img = get_template_directory_uri() . '/assets/img/';
?>
<main>
<section class="hero"><div class="wrap">
<p class="eyebrow">Puertas interiores · Blindadas · Acorazadas<?php if ($zona) echo ' · ' . esc_html($zona); ?></p>
<h1>Tu casa, segura y bonita<br>desde la puerta.</h1>
<p>Instalamos <strong>puertas interiores, blindadas y acorazadas</strong>. Presupuestos claros, sin letra pequeña y acabados cuidados al detalle. Tú eliges el diseño, nosotros hacemos el resto.</p>
<div class="cta"><a class="btn" href="#contacto">Solicitar presupuesto</a><a class="btn ghost" href="#puertas">Ver tipos de puerta</a></div>
<img src="<?php echo esc_url($img . 'hero.jpg'); ?>" alt="Puerta de entrada de roble instalada en una vivienda moderna">
</div></section>

<section id="puertas"><div class="wrap">
<h2>Qué instalamos</h2><p class="sub">Tres especialidades, un mismo compromiso: que la puerta quede perfecta a la primera.</p>
<div class="grid">
<article class="card"><a class="card-photo" href="<?php echo esc_url(home_url('/puertas-interiores/')); ?>" aria-label="Ver puertas interiores"><img loading="lazy" src="<?php echo esc_url($img . 'interior.jpg'); ?>" alt="Puerta interior blanca lacada en un pasillo luminoso"></a><div class="body"><span class="tag">Interior</span><h3><a href="<?php echo esc_url(home_url('/puertas-interiores/')); ?>">Puertas interiores</a></h3><p>Renueva tu casa sin meterte en una reforma. Laminadas, lacadas o de madera, con herrajes silenciosos y acabado a juego con tu suelo.<a class="more" href="<?php echo esc_url(home_url('/puertas-interiores/')); ?>">Ver modelos →</a></p></div></article>
<article class="card"><a class="card-photo" href="<?php echo esc_url(home_url('/puertas-blindadas/')); ?>" aria-label="Ver puertas blindadas"><img loading="lazy" src="<?php echo esc_url($img . 'blindada.jpg'); ?>" alt="Puerta blindada con acabado en madera vista desde el recibidor"></a><div class="body"><span class="tag">Seguridad</span><h3><a href="<?php echo esc_url(home_url('/puertas-blindadas/')); ?>">Puertas blindadas</a></h3><p>Refuerza tu entrada con hoja de acero, cerradura de seguridad y cilindro antibumping. Tranquilidad real sin renunciar al diseño.<a class="more" href="<?php echo esc_url(home_url('/puertas-blindadas/')); ?>">Ver modelos →</a></p></div></article>
<article class="card"><a class="card-photo" href="<?php echo esc_url(home_url('/puertas-acorazadas/')); ?>" aria-label="Ver puertas acorazadas"><img loading="lazy" src="<?php echo esc_url($img . 'acorazada.jpg'); ?>" alt="Puerta acorazada gris antracita en la entrada de una casa"></a><div class="body"><span class="tag">Máxima protección</span><h3><a href="<?php echo esc_url(home_url('/puertas-acorazadas/')); ?>">Puertas acorazadas</a></h3><p>La opción más segura para tu vivienda: estructura integral de acero, bisagras protegidas, cerradura multipunto y acabado a tu gusto.<a class="more" href="<?php echo esc_url(home_url('/puertas-acorazadas/')); ?>">Ver modelos →</a></p></div></article>
</div></div></section>

<!-- Casos y testimonios de ejemplo para la maqueta: sustituir por trabajos y reseñas reales antes de publicar. -->
<section id="casos"><div class="wrap">
<h2>Casos de éxito</h2><p class="sub">Así puede quedar tu casa cuando la puerta se instala bien.</p>
<div class="grid">
<article class="card"><img loading="lazy" src="<?php echo esc_url($img . 'caso-interior.jpg'); ?>" alt="Pasillo renovado con puertas interiores blancas"><div class="body"><h3>Puertas interiores en un piso</h3><p>Un cambio sencillo que transforma el pasillo entero: puertas nuevas, herrajes discretos y acabado a juego con el suelo.</p></div></article>
<article class="card"><img loading="lazy" src="<?php echo esc_url($img . 'caso-acorazada.jpg'); ?>" alt="Entrada de vivienda con puerta acorazada de roble"><div class="body"><h3>Acorazada en vivienda unifamiliar</h3><p>De una puerta débil a una entrada sólida y bonita, sin perder luz ni estilo en el recibidor.</p></div></article>
<article class="card"><img loading="lazy" src="<?php echo esc_url($img . 'caso-blindada.jpg'); ?>" alt="Puerta blindada chapada en madera en un recibidor"><div class="body"><h3>Blindada con acabado en madera</h3><p>Seguridad por dentro, calidez por fuera: blindada chapada en roble a juego con el parquet.</p></div></article>
</div><p class="note">Imágenes de ejemplo para la maqueta; se sustituirán por fotos de trabajos reales.</p></div></section>

<section id="clientes"><div class="wrap">
<h2>Clientes satisfechos</h2><p class="sub">Lo que buscamos en cada instalación: puntualidad, limpieza y un acabado que se note.</p>
<?php $trustindex = get_theme_mod('almarau_trustindex', ''); if ($trustindex) : ?>
<?php echo do_shortcode($trustindex); ?>
<?php else : ?>
<div class="grid">
<div class="quote"><div class="stars" aria-label="Cinco estrellas">★★★★★</div><p>«Vinieron a medir, me pasaron el presupuesto claro y la puerta quedó perfecta. Limpios y puntuales.»</p><footer><b>Cliente de puerta acorazada</b></footer></div>
<div class="quote"><div class="stars" aria-label="Cinco estrellas">★★★★★</div><p>«Cambiamos todas las puertas interiores y parece otra casa. El acabado es de otro nivel, ni una rendija.»</p><footer><b>Cliente de puertas interiores</b></footer></div>
<div class="quote"><div class="stars" aria-label="Cinco estrellas">★★★★★</div><p>«Me explicaron la diferencia entre blindada y acorazada sin venderme humo. Elegí la que necesitaba.»</p><footer><b>Cliente de puerta blindada</b></footer></div>
</div><p class="note">Testimonios de ejemplo para la maqueta; se sustituirán por reseñas reales.</p><?php endif; ?></div></section>

<section><div class="wrap">
<h2>Así de fácil</h2><p class="sub">De la primera llamada a tu puerta nueva, en cinco pasos.</p>
<div class="steps">
<div class="step"><div class="num">01</div><h3>Presupuesto orientativo</h3><p>Cuéntanos qué puerta necesitas y te damos un precio orientativo sin compromiso.</p></div>
<div class="step"><div class="num">02</div><h3>Medición</h3><p>Vamos a tu casa, medimos y te asesoramos según lo que necesites.</p></div>
<div class="step"><div class="num">03</div><h3>Presupuesto cerrado</h3><p>Precio final por escrito, sin sorpresas ni letra pequeña.</p></div>
<div class="step"><div class="num">04</div><h3>Instalación cuidada</h3><p>Retiramos la puerta antigua y dejamos la zona limpia.</p></div>
<div class="step"><div class="num">05</div><h3>Revisión final</h3><p>Comprobamos contigo cierre, ajuste y acabado antes de irnos.</p></div>
</div></div></section>

<section id="contacto"><div class="wrap"><div class="final">
<h2>Pide tu presupuesto</h2><p>Cuéntanos qué puerta necesitas y te pasamos presupuesto sin compromiso. Si lo prefieres, escríbenos directamente por <a href="<?php echo esc_url($wa); ?>" style="text-decoration:underline">WhatsApp</a>.</p>
<?php if (isset($_GET['presupuesto']) && $_GET['presupuesto'] === 'ok') : ?><div class="form-ok">Gracias, hemos recibido tu solicitud. Te contactaremos muy pronto.</div><?php endif; ?>
<?php if (isset($_GET['presupuesto']) && $_GET['presupuesto'] === 'error') : ?><div class="form-error">No hemos podido enviar tu solicitud. Revisa los campos obligatorios o escríbenos directamente por <a href="<?php echo esc_url($wa); ?>" style="text-decoration:underline">WhatsApp</a> y te atendemos enseguida.</div><?php endif; ?>
<form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<input type="hidden" name="action" value="almarau_presupuesto"><?php wp_nonce_field('almarau_presupuesto'); ?>
<label>Nombre*<input type="text" name="nombre" required autocomplete="name" placeholder="Tu nombre"></label>
<label>Teléfono*<input type="tel" name="telefono" required autocomplete="tel" placeholder="600 000 000"></label>
<label>Email<input type="email" name="email" autocomplete="email" placeholder="tu@email.com"></label>
<label>Tipo de puerta*<select name="tipo_puerta" id="tipo-puerta" required>
<option value="">Elige una opción</option>
<option>Puertas interiores</option>
<option>Puerta blindada</option>
<option>Puerta acorazada</option>
<option>No lo sé, necesito asesoramiento</option>
</select></label>
<label id="cantidad-interiores" hidden>¿Cuántas puertas interiores?<input type="number" name="cantidad_interiores" min="1" max="50" placeholder="Ej.: 5"></label>
<label>Municipio*<input type="text" name="municipio" required autocomplete="address-level2" placeholder="Ej.: Barcelona"></label>
<label>Dirección<input type="text" name="direccion" autocomplete="street-address" placeholder="Calle y número"></label>
<label class="full">Cuéntanos qué necesitas<textarea name="mensaje" rows="4" placeholder="Ej.: quiero cambiar la puerta de entrada de mi piso, vivo en…"></textarea></label>
<label class="check full"><input type="checkbox" name="privacidad" required> Acepto que me contactéis para preparar mi presupuesto.</label>
<button class="btn full" type="submit">Solicitar presupuesto</button>
</form>

</div></div></section>

<script>
var sel=document.getElementById('tipo-puerta'),cant=document.getElementById('cantidad-interiores');
sel.addEventListener('change',function(){var es=sel.value==='Puertas interiores';cant.hidden=!es;cant.querySelector('input').required=es;});
</script>
</main>
<a class="wa-float" href="<?php echo esc_url($wa); ?>" aria-label="Escribir por WhatsApp"><svg viewBox="0 0 24 24" width="34" height="34" fill="#fff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
<?php get_footer(); ?>
