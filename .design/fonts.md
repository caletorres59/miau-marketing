# Tipografía — MiauMarketing

> Dos fuentes, un propósito claro: **Cormorant Garamond** para los momentos editoriales importantes,
> **DM Sans** para todo lo demás. Relación aproximada 20/80.

## Las dos fuentes

### Cormorant Garamond — Serif editorial / Momentos importantes (20%)
- **Uso**: H1, H2, H3 semánticos, `.section-title`, títulos de página hero, CTA headlines,
  `blockquote`, manifesto, decoraciones tipográficas grandes, logos de marca del sitio
- **Weights cargados**: 400, 500, 700, 900 + italic 400 y 700
- **Característica**: serif contemporánea con formas orgánicas y cálidas, diseñada para display.
  Su italic es expresivo sin ser recargado. Contrasta bien con DM Sans sin chocar.
- **Eje opsz**: usar tamaños grandes (≥ 1.5rem) para que el eje óptico trabaje a su favor
- `font-family: 'Cormorant Garamond', Georgia, serif`  → `$font-display`

### DM Sans — Sans minimalista / UI y cuerpo (80%)
- **Uso**: párrafos, subtítulos de cards, navegación, botones, labels, formularios,
  nombres en cards de equipo, títulos de FAQ, pasos de proceso, precios, todo lo funcional
- **Weights cargados**: 300 (light), 400 (regular), 500 (medium), 600 (semibold) + italic 400
- **Característica**: geométrica pero cálida, excelente legibilidad a cualquier tamaño,
  no tecno ni fría — compatible con la paleta crema/tierra
- `font-family: 'DM Sans', system-ui, sans-serif`  → `$font-primary`

---

## Dónde va cada fuente

| Elemento                          | Fuente     | Peso | Tamaño aprox.               |
|-----------------------------------|------------|------|-----------------------------|
| H1 / Hero headline                | Cormorant Garamond   | 700  | `clamp(3.25rem, 7.5vw, 7rem)` |
| H2 / Section title                | Cormorant Garamond   | 700  | `clamp(2.25rem, 4.5vw, 4rem)` |
| H3                                | Cormorant Garamond   | 700  | `clamp(1.5rem, 2.5vw, 2.25rem)` |
| CTA final headline                | Cormorant Garamond   | 700  | `clamp(2.75rem, 5.5vw, 5rem)` |
| Page hero title (páginas internas)| Cormorant Garamond   | 700  | `clamp(2.75rem, 6vw, 5.5rem)` |
| Blockquote / manifesto            | Cormorant Garamond   | 400i | `clamp(1.5rem, 3vw, 2.5rem)`  |
| Logo wordmark del sitio           | Cormorant Garamond   | 700  | `1.375rem`                    |
| Decoración `"` en testimonios     | Cormorant Garamond   | 400  | `2.5rem–5rem`                 |
| **H4 / Títulos de card**          | **DM Sans**| 600  | `1.0625rem–1.375rem`          |
| **Cuerpo / Párrafo**              | **DM Sans**| 300–400 | `1rem`                     |
| **Lead / Intro**                  | **DM Sans**| 300  | `clamp(1rem, 2vw, 1.25rem)`  |
| **Label de sección**              | **DM Sans**| 500  | `0.6875rem` uppercase        |
| **Navegación**                    | **DM Sans**| 500  | `0.9375rem`                   |
| **Botones**                       | **DM Sans**| 500  | `0.9375rem`                   |
| **FAQ / Acordeón**                | **DM Sans**| 600  | `1.0625rem`                   |
| **Formularios**                   | **DM Sans**| 400–500 | `0.9375rem`                |
| **Precios**                       | **DM Sans**| 300–700 | variable                   |

---

## Reglas de combinación

- **Nunca** usar Cormorant Garamond por debajo de `1.375rem` — a tamaños pequeños pierde elegancia
- **Nunca** dos serifs diferentes en la misma sección
- Las itálicas de Cormorant Garamond son un recurso expresivo — usarlas en frases cortas clave
  (tagline del hero, cita del manifesto, una palabra en un título grande)
- `letter-spacing: -0.02em` a `-0.03em` en Cormorant Garamond grande — apretado es editorial
- `letter-spacing: normal` en DM Sans cuerpo — no track out el sans
- Labels uppercase (`SERVICIOS`, `PORTAFOLIO`): DM Sans 500, `letter-spacing: 0.16em`

## Espaciado y ritmo

| Contexto           | `line-height` |
|--------------------|---------------|
| Títulos Cormorant Garamond   | `1.05–1.1`    |
| Subtítulos DM Sans | `1.3–1.4`     |
| Body DM Sans       | `1.7`         |
| Lead DM Sans       | `1.75`        |
| Labels uppercase   | `1`           |

## Import Google Fonts (`header.php`)

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Cormorant Garamond:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,700;0,9..144,900;1,9..144,400;1,9..144,700&display=swap" rel="stylesheet">
```

## Tailwind config

```js
fontFamily: {
  display: ['Cormorant Garamond', 'Georgia', 'serif'],
  serif:   ['Cormorant Garamond', 'Georgia', 'serif'],
  sans:    ['DM Sans', 'system-ui', 'sans-serif'],
}
```
