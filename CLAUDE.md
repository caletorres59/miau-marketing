# MiauMarketing — Contexto del proyecto

## Instrucciones para Claude
Antes de hacer cualquier cambio de diseño visual (colores, tipografía, espaciado, componentes), leer:
- `.design/README.md` — índice y resumen de toda la dirección de diseño
- `.design/palette.md` — paleta cálida/editorial y cuándo usar cada color
- `.design/fonts.md` — Playfair Display + DM Sans, escala y reglas
- `.design/referencias.md` — referencias visuales y principios generales
- `.design/motion.md` — animaciones, duraciones, easing, hover
- `.design/fotografia.md` — estilo fotográfico y tratamiento de imágenes
- `.design/composicion.md` — layout, grid, ritmo visual por sección
- `.design/references/` — screenshots de inspiración (si hay archivos)

**CAMBIO DE DIRECCIÓN (mayo 2026):** el sitio migró de dark theme (negro + lima) a un
lenguaje editorial cálido (cremas, tierras, terracota). Tipografía: Playfair Display + DM Sans.

Guía completa del flujo de trabajo del equipo: `FLUJO-TRABAJO.md`

## Qué es
Tema custom de WordPress para **MiauMarketing**, agencia de marketing digital y desarrollo web con sede en Bogotá, Colombia. El sitio y todo su contenido están en **español**. Autor: Cale. Versión: 1.0.0.

## Stack tecnológico
- **CMS**: WordPress 6.7+ / PHP 8.0+
- **Estilos**: Tailwind CSS 3.4 + SCSS (Sass), compilados con Vite 5 y PostCSS/Autoprefixer
- **JavaScript**: ES Modules — GSAP 3.12 (animaciones), Swiper 12 (carruseles)
- **Campos**: Advanced Custom Fields (ACF) para toda la gestión de contenido editable
- **Base de datos**: MySQL 8.0
- **Entorno de desarrollo local**: Docker Compose (o XAMPP / Local by Flywheel)

## Paleta y tipografía (tema actual — editorial cálido)

> ⚠️ Los valores de abajo son los ACTUALES tras el cambio de dirección de mayo 2026.
> La tabla antigua (dark theme) ya no aplica.

| Token SCSS | Valor hex | Token Tailwind | Uso |
|---|---|---|---|
| `$color-bg` | `#FBF7F0` | `mm-bg` | Fondo principal (crema) |
| `$color-surface` | `#FEFCF8` | `mm-surface` | Superficies de cards |
| `$color-bg-alt` | `#E8D9C4` | `mm-bg-alt` / `mm-sand` | Secciones alternas, testimonials |
| `$color-bg-dark` | `#1C1510` | `mm-bg-dark` | Footer, CTA final, secciones oscuras |
| `$color-accent` | `#B8603D` | `mm-accent` | **Terracota — SOLO en CTAs y detalles estructurales** |
| `$color-wine` | `#5C2433` | `mm-wine` | Hover de botones primarios |
| `$color-olive` | `#6B7C4F` | `mm-olive` | Tags de categorías |
| `$color-text` | `#1C1510` | `mm-text` | Texto principal |
| `$color-muted` | `#5C4F42` | `mm-muted` | Labels de sección, texto secundario |
| `$color-text-light` | `#FEFCF8` | — | Texto sobre fondos oscuros |
| `$color-border` | `#E2D3BC` | `mm-border` | Bordes de cards y separadores |

**Regla crítica:** el terracota (`$color-accent`) aparece ÚNICAMENTE en botones CTA y detalles estructurales mínimos. Nunca en labels de sección, ni texto corrido.

Fuentes: **Playfair Display** (display/headings, 400–900 + italic) + **DM Sans** (body/UI, 300–600).
Tipografía responsiva con `clamp()`. Google Fonts cargado en `header.php`.

## Estructura de directorios (tema)
```
wp-content/themes/miau-marketing/
├── assets/
│   ├── js/
│   │   ├── main.js              # Entry point JS
│   │   └── modules/             # animations, counter, cursor, faq, marquee, nav
│   ├── scss/
│   │   ├── main.scss            # Entry point SCSS
│   │   ├── base/                # variables, reset, typography, animations
│   │   ├── layout/              # header, footer, grid
│   │   └── components/          # hero, cards, portfolio, pricing, testimonials, etc.
│   └── dist/                    # Output compilado por Vite (no editar manualmente)
├── inc/
│   ├── setup.php                # Theme support, image sizes, menus, limpieza de <head>
│   ├── enqueue.php              # Encola CSS/JS compilados con cache-busting
│   ├── cpt.php                  # CPT: Portfolio + taxonomía Portfolio Category
│   ├── acf-fields.php           # Definición de todos los field groups ACF
│   └── seo.php                  # Schema.org, Open Graph, Twitter Card
├── template-parts/
│   ├── header/nav.php
│   ├── footer/footer-content.php
│   └── sections/                # hero, clients-marquee, services-preview, stats,
│                                #   portfolio-preview, testimonials, cta-final
├── templates/                   # Page templates: portafolio, marketing, desarrollo-web,
│                                #   contacto, nosotros, template-settings (ACF global)
├── functions.php                # Bootstrap: define MM_VERSION, MM_DIR, MM_URI; carga inc/
├── front-page.php               # Homepage
├── single.php                   # Item individual de portafolio
├── page.php / archive.php / 404.php
├── header.php / footer.php
├── style.css                    # Metadata del tema (no contiene estilos reales)
├── seed.php                     # Seeder de contenido demo
├── tailwind.config.js
├── vite.config.js
└── package.json
```

## Flujo de desarrollo local
```bash
# 1. Levantar WordPress (con Docker — ajustar según entorno)
docker compose up -d
# → WordPress disponible en http://localhost:8080

# 2. Compilar assets (en wp-content/themes/miau-marketing/)
npm run dev      # watch + rebuild en cambios
npm run build    # build de producción

# 3. Poblar contenido demo (solo una vez en entorno fresco, con Docker)
docker compose exec wordpress php /var/www/html/wp-content/themes/miau-marketing/seed.php
```

## Publicación en producción
El sitio corre como **export estático en Netlify**, generado con Simply Static.

```
WordPress local → Simply Static → static-export/ → GitHub → Netlify (auto-deploy)
```

| Repo | URL | Contenido |
|---|---|---|
| Tema WP | `caletorres59/miau-marketing` | Código fuente del tema |
| Export estático | `juandic24/miau-marketing-static` | HTML publicado en Netlify |

Push al repo estático:
```bash
cd wp-content/themes/miau-marketing/static-export
git add . && git commit -m "descripción" && git push
```

## Constantes PHP del tema
```php
MM_VERSION  // '1.0.0'
MM_DIR      // get_template_directory()
MM_URI      // get_template_directory_uri()
```

## Custom Post Types
| CPT | Slug | Taxonomía |
|---|---|---|
| Portfolio | `/portafolio` | Portfolio Category (`/portafolio/categoria`) |

Ambos ocultos del REST API.

## ACF Field Groups (acf-fields.php)
| Grupo | Página | Campos principales |
|---|---|---|
| Global Settings | `template-settings.php` | WhatsApp, email, Instagram, LinkedIn, dirección, CTA text/URL |
| Home Hero | front-page | Tagline, headline, subtext, 2 CTAs (texto + URL), imagen bg opcional |
| Stats | front-page | Repeater: número, sufijo (%, +), label |
| Clients | front-page | Repeater: logo, nombre, URL opcional |
| Testimonials | front-page | Repeater: foto, nombre, empresa, rol, review, rating (3–5) |
| Services, Pricing, Portfolio, Team | páginas específicas | Ver acf-fields.php |

## Módulos JavaScript (assets/js/modules/)
| Archivo | Función |
|---|---|
| `animations.js` | Scroll triggers y animaciones de entrada (GSAP) |
| `counter.js` | Contadores numéricos animados |
| `cursor.js` | Cursor personalizado |
| `faq.js` | Acordeón FAQ |
| `marquee.js` | Carrusel de logos infinito (Swiper) |
| `nav.js` | Menú mobile toggle |

## Export estático
El sitio se exporta a HTML estático usando el plugin **Simply Static**.

- Output: `wp-content/themes/miau-marketing/static-export/`
- Contiene: `index.html` (homepage) + carpetas por página (`/contacto`, `/desarrollo-web`, `/marketing-digital`, `/nosotros`, `/portafolio`) + assets copiados
- Flujo: desde el WP admin → Simply Static → Generate → los archivos se escriben en esa carpeta

## Estado del entorno (última sesión — mayo 2026)

### Completado
- ACF instalado y activo. `seed.php` ejecutado — base de datos tiene contenido demo.
- **Migración completa dark → editorial cálido** implementada en todos los archivos SCSS.
- `tailwind.config.js` actualizado con nueva paleta y fuentes.
- `header.php` — `theme-color` crema, Google Fonts (DM Sans + Playfair Display).
- `.design/` creada: `README.md`, `palette.md`, `fonts.md`, `referencias.md`, `motion.md`, `fotografia.md`, `composicion.md`.
- **Export estático generado** con Simply Static (945 archivos) y publicado en Netlify vía `juandic24/miau-marketing-static`. El sitio está vivo.
- **Simply Static — configuración funcional**: para que funcione desde el admin de WP en Docker, la `origin_url` debe ser `http://host.docker.internal:8080` (no `localhost`). El mu-plugin `docker-url-rewrite.php` redirige las peticiones HTTP internas de WP. Antes de cada export conviene truncar `wp_simply_static_pages` y verificar esa opción.

### Fixes mobile/desktop aplicados (mayo 2026)
- **`_reset.scss`**: `overflow-x: hidden` en `html` y `body`; `body.menu-open { overflow: hidden; touch-action: none }`.
- **`_header.scss`**: Header con fondo crema siempre visible en mobile (`@media max-width: 1024px`). Hamburger: 40px → 44px touch target. `.site-nav__cta { display: none !important }` en mobile — el `!important` es necesario porque `.btn { display: inline-flex }` tiene la misma especificidad y aparece después en el CSS compilado, anulando la regla sin `!important`. `.site-nav__mobile.is-open` ahora tiene `display: block` explícito y `max-height: 80vh`.
- **`nav.js`**: `stopPropagation` en click del toggle; el menú se cierra al tocar un link; función `closeMenu()` centralizada.
- **`_service-page.scss`** — proceso en mobile: `margin-left: 2.25rem → 3.5rem` (círculos alejados del borde). Proceso en desktop: la línea horizontal ahora va de `left: calc(1.5rem + 22px)` a `right: calc(25% - 1.5rem - 22px)` (centro de círculo 01 a centro de 04). Background de la línea: gradiente terracota → `$color-border`.

### Pendiente para próxima sesión
- **Docker**: si no responde, reiniciar Docker Desktop → `docker compose up -d` → WordPress en `http://localhost:8080`.
- **Contact form en estático**: CF7 no funciona en HTML estático (requiere PHP/REST API). Evaluar Netlify Forms o Formspree como reemplazo para la página de contacto.
- Instagram: los links siguen como `#` placeholder — actualizar cuando haya cuenta real.

## Plugins requeridos
- Advanced Custom Fields (ACF) — instalado
- Simply Static — para export a HTML estático
- Yoast SEO
- Contact Form 7
- Polylang (i18n)
- WP Mail SMTP

## Pages del sitio
| Página | Template | Descripción |
|---|---|---|
| Inicio | `front-page.php` | Hero → Clientes → Servicios → Stats → Portafolio → Testimonios → CTA |
| Marketing Digital | `templates/page-marketing.php` | Servicio, features, pricing, proceso |
| Desarrollo Web | `templates/page-desarrollo-web.php` | Servicio, features, pricing, proceso |
| Portafolio | `templates/page-portafolio.php` | Grid con filtro por categoría |
| Nosotros | `templates/page-nosotros.php` | Equipo, valores, timeline |
| Contacto | `templates/page-contacto.php` | Formulario + info de contacto |
