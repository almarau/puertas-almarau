# Puertas Almarau

Web single page en WordPress: instalación de **puertas interiores, puertas blindadas y puertas acorazadas**.
Tema propio y ligero (sin Elementor), con imágenes incluidas en el tema.

## Verla ya, sin instalar nada

Abre `preview.html` con doble clic en el navegador. Es una vista previa visual de la misma página.

## Correrla en local con WordPress

Con Docker instalado, desde esta carpeta:

```bash
docker compose up -d
```

Espera unos segundos y abre http://localhost:8080 — WordPress se instala solo y el tema queda activado, sin asistente manual.

- Panel: http://localhost:8080/wp-admin (usuario `admin`, contraseña `admin`, solo para local)
- Parar: `docker compose down`
- Empezar de cero borrando datos locales: `docker compose down -v`

## Personalizar sin tocar código

En el panel: **Apariencia > Personalizar > Puertas Almarau: contacto**

- WhatsApp de empresa (prefijo país + número, solo dígitos). El que viene por defecto es el real de empresa, `34747028557` (747 028 557).
- Zona de trabajo (ej.: Barcelona y alrededores).

Textos e imágenes: `wp-content/themes/puertas-almarau/front-page.php` y `assets/img/`.
Estilos: `wp-content/themes/puertas-almarau/style.css`.

## Antes de publicar (checklist)

- [ ] Poner el WhatsApp real de empresa.
- [ ] Confirmar zona de trabajo.
- [ ] Sustituir imágenes de ejemplo por fotos de trabajos reales.
- [ ] Sustituir testimonios de ejemplo por reseñas reales y quitar las notas de maqueta.
- [ ] Logo definitivo, si lo hay.
- [ ] Cambiar la contraseña de administrador en producción.

## Subir a GitHub

```bash
git init
git add .
git commit -m "Web single page Puertas Almarau en WordPress"
git branch -M main
git remote add origin <URL-de-tu-repositorio>
git push -u origin main
```

## Subir a Hostinger (más adelante)

1. Instala WordPress en Hostinger.
2. Sube la carpeta del tema a `wp-content/themes/` o comprímela en zip e instálala desde Apariencia > Temas > Añadir nuevo.
3. Activa el tema y ajusta WhatsApp y zona en el Personalizador.
