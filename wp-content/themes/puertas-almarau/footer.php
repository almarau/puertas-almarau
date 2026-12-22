<footer class="site"><div class="wrap">
<div class="footer-grid">
<div><a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-footer-icon.svg" alt="" width="34" height="34"><span>PUERTAS<span>ALMARAU</span></span></a>
<p class="footer-desc">Instalación de puertas interiores, blindadas y acorazadas. Presupuestos claros, sin letra pequeña e instalaciones cuidadas al detalle.</p></div>
<div><h3>Puertas</h3><ul>
<li><a href="<?php echo esc_url(home_url('/puertas-interiores/')); ?>">Puertas interiores</a></li>
<li><a href="<?php echo esc_url(home_url('/puertas-blindadas/')); ?>">Puertas blindadas</a></li>
<li><a href="<?php echo esc_url(home_url('/puertas-acorazadas/')); ?>">Puertas acorazadas</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>#casos">Casos de éxito</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>#clientes">Clientes satisfechos</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>#contacto">Solicitar presupuesto</a></li>
</ul></div>
<div><h3>Legal</h3><ul>
<li><a href="<?php echo esc_url(home_url('/aviso-legal/')); ?>">Aviso legal</a></li>
<li><a href="<?php echo esc_url(home_url('/politica-privacidad/')); ?>">Política de privacidad</a></li>
<li><a href="<?php echo esc_url(home_url('/politica-de-cookies/')); ?>">Política de cookies</a></li>
</ul></div>
</div>
<div class="footer-bottom"><span>© <?php echo date('Y'); ?> Puertas Almarau. Todos los derechos reservados.</span><span>Puertas interiores · Blindadas · Acorazadas</span></div>
</div></footer>
<?php $wa_num = preg_replace('/\D+/', '', get_theme_mod('almarau_whatsapp', '34747028557')); $wa = 'https://wa.me/' . $wa_num . '?text=' . urlencode('Hola, quiero presupuesto para una puerta.'); ?>
<a class="wa-float" href="<?php echo esc_url($wa); ?>" aria-label="Escribir por WhatsApp"><svg viewBox="0 0 24 24" width="34" height="34" fill="#fff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
<?php wp_footer(); ?></body></html>
