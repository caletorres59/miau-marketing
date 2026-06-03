# MiauMarketing — Guía de desarrollo y mantenimiento

---

## 1. Arquitectura actual

El WordPress corre localmente (XAMPP, Local, Docker o similar — lo que uses para desarrollo). El sitio en producción es un export estático generado con el plugin Simply Static.

```
WordPress (local — XAMPP / Local / Docker)
    └── Plugin: Simply Static
            └── genera HTML estático → /wp-content/themes/miau-marketing/static-export/
                    └── GitHub: juandic24/miau-marketing-static
                            └── Netlify (auto-deploy en cada push)
                                    └── https://[url].netlify.app
```

**Stack del tema:**
- WordPress 6.7+ / PHP 8.0+
- Tailwind CSS 3.4 + SCSS compilado con Vite 5
- JS: ES Modules — GSAP 3.12 (animaciones), Swiper 12 (carruseles)
- ACF (Advanced Custom Fields) para gestión de contenido editable
- Plugin Simply Static para exportar a HTML puro

**Plugins instalados y necesarios:**
- Advanced Custom Fields (ACF)
- Simply Static
- Yoast SEO
- Contact Form 7
- WP Mail SMTP
- Polylang

**Limitaciones de este setup:**
- WordPress solo corre en local — no hay CMS accesible en producción
- Formularios de contacto no funcionan (sin backend PHP en Netlify)
- Plugins como Google Site Kit no aplican en el export estático
- Cada cambio de contenido requiere: editar en WP local → exportar con Simply Static → push

**Repositorios:**
| Repo | Contenido |
|---|---|
| `caletorres59/miau-marketing` | Código fuente del tema WordPress |
| `juandic24/miau-marketing-static` | Export estático — lo que está en Netlify |

**Compilar assets del tema:**
```bash
# Dentro de /wp-content/themes/miau-marketing/
npm run dev      # watch — reconstruye en cada cambio
npm run build    # build de producción

# Push del export estático a Netlify
cd wp-content/themes/miau-marketing/static-export
git add . && git commit -m "descripción" && git push
```

---

## 2. Arquitectura objetivo — WordPress en Hostinger

Cuando el proyecto escale, mover WordPress a hosting real elimina todas las limitaciones actuales. Hostinger tiene planes desde ~$3–5/mes con PHP + MySQL.

```
Hostinger (PHP + MySQL)
    └── WordPress en producción
            └── Tema miau-marketing instalado
                    └── Dominio propio
```

**Qué se gana:**
- CMS accesible en producción → el cliente edita contenido sin depender del desarrollador
- Formularios funcionan nativamente (Contact Form 7 + WP Mail SMTP)
- Google Site Kit disponible (GA4, Search Console, PageSpeed desde el admin de WP)
- Simply Static ya no es necesario — el sitio es dinámico
- El tema funciona sin cambios — solo subirlo vía FTP o desde WP Admin (Apariencia → Temas → Subir)

**Migración:**
1. Contratar plan en Hostinger con WordPress preinstalado
2. Subir el tema vía FTP o ZIP desde WP Admin
3. Instalar plugins: ACF, Yoast SEO, Contact Form 7, WP Mail SMTP, Polylang, Google Site Kit
4. Migrar contenido (exportar XML desde WP local → importar en Hostinger, o seed manual)
5. Apuntar dominio a Hostinger (cambio de DNS)

---

## 3. Diseño y desarrollo del front

### Flujo con Claude Code


**CLAUDE.md — memoria del proyecto**

Al abrir Claude Code en la carpeta del proyecto, lo primero que hace es leer `CLAUDE.md`. Ese archivo contiene el stack, la estructura, los comandos y — clave para diseño — una instrucción explícita de leer la carpeta `.design/` antes de hacer cualquier cambio visual:

```
Antes de hacer cualquier cambio de diseño visual, leer:
  .design/palette.md    → colores y cuándo usarlos
  .design/fonts.md      → tipografía, escala y reglas
  .design/referencias.md → estilo general e inspiración
  .design/references/   → screenshots de referencia
```

Esto garantiza que Claude siempre trabaje dentro de la paleta, las fuentes y el estilo definidos, sin necesidad de repetirlo en cada conversación.

**Carpeta .design — sistema de referencia visual**

```
.design/
├── palette.md         # colores del proyecto, tokens Tailwind, cuándo usar cada uno
├── fonts.md           # fuentes, escala tipográfica, reglas de uso
├── referencias.md     # notas de estilo general y links de inspiración
├── references/        # screenshots de páginas de referencia o inspiración
└── components/        # ejemplos HTML de componentes reutilizables
```

Para alimentar la referencia visual (cualquier miembro del equipo puede hacerlo):
1. Guardar screenshot en `.design/references/nombre-descriptivo.png`
2. Agregar nota en `.design/referencias.md` explicando qué se quiere replicar y dónde aplicarlo
3. En la próxima sesión Claude lee esos archivos antes de tocar el diseño

**Paleta y tipografía actuales** (detalle completo en `.design/palette.md` y `.design/fonts.md`):

| Token Tailwind | Hex | Uso |
|---|---|---|
| `mm-bg` | `#080808` | Fondo principal |
| `mm-accent` | `#C8FF00` | CTA, highlights, activos |
| `mm-accent-2` | `#7B2FFF` | Elementos secundarios |
| — | `#F5F5F5` | Texto principal |
| — | `#888888` | Texto secundario |

Fuentes: **Syne** (headings) · **Inter** (body) · **JetBrains Mono** (stats/mono)

**Flujo para un cambio de diseño:**
```
1. Claude lee CLAUDE.md → lee .design/ (paleta, fuentes, referencias)
2. Se describe el cambio (texto, screenshot, o URL de referencia)
3. Claude edita SCSS o HTML directamente
4. npm run build — Vite compila Tailwind + SCSS
5. Actualiza /static-export/
6. git push → Netlify re-deploya (~30 seg)
```

### Estructura de carpetas del tema

```
wp-content/themes/miau-marketing/
├── assets/scss/
│   ├── base/          # variables, reset, tipografía, animaciones
│   ├── layout/        # header, footer, grid
│   └── components/    # hero, cards, portfolio, pricing, etc.
├── assets/js/modules/ # animations, counter, cursor, faq, marquee, nav
├── assets/dist/       # output compilado por Vite — NO editar manualmente
├── inc/               # PHP: setup, enqueue, CPT, ACF fields, SEO
├── template-parts/    # fragmentos HTML reutilizables (secciones)
├── templates/         # page templates por página
└── static-export/     # HTML exportado por Simply Static → va a Netlify
```

### Automatización con hooks de Claude Code

Los hooks ejecutan comandos automáticamente cuando Claude hace ciertas acciones. Se configuran en `.claude/settings.json`.

**Hook útil — compilar automáticamente al editar SCSS:**
```json
{
  "hooks": {
    "PostToolUse": [
      {
        "matcher": "Edit|Write",
        "hooks": [
          {
            "type": "command",
            "command": "cd wp-content/themes/miau-marketing && npm run build 2>/dev/null"
          }
        ]
      }
    ]
  }
}
```

Con esto, cada vez que Claude edita un archivo del tema, el build corre solo sin pedírselo.

### Prototipar componentes

Para explorar ideas antes de tocar el código, usar **claude.ai** en el navegador — genera HTML/CSS renderizado visualmente en el chat. Una vez aprobado, se integra al tema desde Claude Code.

---

## 4. Monitoreo en producción

### Google Analytics 4 — tráfico y comportamiento

**Setup actual (export estático, sin PHP en producción):**

1. Crear propiedad en https://analytics.google.com → obtener Measurement ID (`G-XXXXXXXXXX`)
2. Pedirle a Claude: *"Agrega GA4 con el ID G-XXXXXXXXXX a todos los HTML del export"*
3. Claude inyecta el script en el `<head>` de cada página y hace push

Script que se agrega:
```html
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

**Con WordPress en Hostinger:** instalar **Google Site Kit** — conecta GA4, Search Console y PageSpeed desde el admin de WP sin tocar código.

### Google Search Console — SEO e indexación

1. Agregar propiedad en https://search.google.com/search-console
2. Verificación por archivo HTML: Google entrega un archivo `google[hash].html`
3. Pedirle a Claude: *"Agrega este archivo al static export y haz push"*
4. Completar verificación en Search Console

Muestra: palabras clave, impresiones, clicks, errores de indexación, cobertura de páginas.

### UptimeRobot — monitoreo de disponibilidad

Alerta por email/SMS si el sitio cae. Gratis hasta 50 monitores.

Setup en https://uptimerobot.com:
- Monitor type: `HTTP(s)`
- URL: dominio de Netlify (o dominio propio cuando se tenga)
- Intervalo: 5 minutos

No requiere cambios en el código.

---

## 5. Herramientas de referencia

| Herramienta | Uso | Enlace |
|---|---|---|
| Claude Code | Desarrollo y diseño asistido por IA | https://claude.ai/code |
| claude.ai | Prototipar componentes visualmente | https://claude.ai |
| Netlify | Hosting del export estático | https://netlify.com |
| UptimeRobot | Monitoreo de disponibilidad | https://uptimerobot.com |
| Google Analytics | Tráfico y comportamiento | https://analytics.google.com |
| Google Search Console | SEO y palabras clave | https://search.google.com/search-console |
| Google Site Kit (plugin WP) | Todo lo de Google desde el admin de WP | Desde WP Admin → Plugins |
| Hostinger | Hosting objetivo con PHP+MySQL | https://hostinger.com |
| PageSpeed Insights | Rendimiento del sitio | https://pagespeed.web.dev |
