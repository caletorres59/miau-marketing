# Paleta de colores — MiauMarketing (nueva dirección)

> Esta paleta reemplaza el dark theme anterior. El sitio migra a un lenguaje cálido,
> editorial y sensorial. Fondos claros, tierras y acentos orgánicos.

## Colores principales

| Nombre        | Hex       | Token           | Uso principal                                      |
|---------------|-----------|-----------------|---------------------------------------------------|
| Crema base    | `#FBF7F0` | `mm-cream`      | Fondo principal de todo el sitio                   |
| Arena         | `#E8D9C4` | `mm-sand`       | Fondos de secciones alternativas, cards            |
| Terracota     | `#B8603D` | `mm-terracotta` | Acento cálido principal — CTAs, highlights         |
| Oliva suave   | `#6B7C4F` | `mm-olive`      | Acento fresco — badges, íconos, bordes sutiles     |
| Vino profundo | `#5C2433` | `mm-wine`       | Acento de profundidad — tipografía especial, hover |
| Lavanda       | `#C4B5D4` | `mm-lavender`   | Acento suave — decoración, sombras de color        |
| Texto oscuro  | `#1C1510` | `mm-ink`        | Texto principal — máximo contraste sobre crema     |
| Texto medio   | `#5C4F42` | `mm-muted`      | Párrafos secundarios, subtítulos                   |
| Blanco cálido | `#FEFCF8` | `mm-white`      | Cards, overlays, fondos de formulario              |

## Paleta completa (referencia visual)

```
Fondos claros ────────────────────────────────────────────
  Crema base   #FBF7F0  ████████████████████
  Arena        #E8D9C4  ████████████████████
  Blanco cálido #FEFCF8 ████████████████████

Tierra / acentos cálidos ─────────────────────────────────
  Terracota    #B8603D  ████████████████████
  Vino         #5C2433  ████████████████████

Acentos frescos ──────────────────────────────────────────
  Oliva        #6B7C4F  ████████████████████
  Lavanda      #C4B5D4  ████████████████████

Texto ────────────────────────────────────────────────────
  Ink          #1C1510  ████████████████████
  Muted        #5C4F42  ████████████████████
```

## Uso por contexto

### Fondos de sección
- **Secciones principales**: `#FBF7F0` (crema base)
- **Secciones alternantes**: `#E8D9C4` (arena) — para crear ritmo sin romper la calidez
- **Secciones oscuras (poco uso)**: `#1C1510` (ink) con texto crema — solo para momentos de contraste dramático (ej. hero o CTA final)

### Botones
- **Primario**: fondo `#B8603D` terracota, texto `#FEFCF8`
- **Secundario / outline**: borde `#1C1510` ink, texto `#1C1510`, fondo transparente
- **Suave**: fondo `#E8D9C4` arena, texto `#5C2433` vino
- **Hover en primario**: `#5C2433` vino — transición lenta (0.4s ease)

### Tipografía sobre fondos
- Sobre crema/arena → `#1C1510` ink para títulos, `#5C4F42` muted para cuerpo
- Sobre ink oscuro → `#FBF7F0` crema o `#E8D9C4` arena
- **Nunca usar negro puro (#000)** — rompe la calidez

### Acentos decorativos
- Líneas divisorias: `#E8D9C4` arena o `rgba(184, 96, 61, 0.2)` terracota transparente
- Sombras: `rgba(28, 21, 16, 0.08)` ink muy transparente — sombras cálidas, no grises
- Ilustraciones / formas: oliva o lavanda como toques sutiles

## Combinaciones aprobadas

| Fondo          | Texto        | Acento       | Sensación             |
|----------------|--------------|--------------|----------------------|
| Crema `#FBF7F0`| Ink `#1C1510`| Terracota    | Editorial, limpio     |
| Arena `#E8D9C4`| Vino `#5C2433`| Oliva       | Cálido, aspiracional  |
| Ink `#1C1510`  | Crema `#FBF7F0`| Terracota  | Dramático, elegante   |
| Blanco `#FEFCF8`| Ink `#1C1510`| Lavanda    | Suave, confianza      |

## Lo que NO hacer

- No usar negro puro `#000000` ni blanco puro `#FFFFFF`
- No usar la terracota en texto largo — solo para highlights y CTAs
- No combinar lavanda y terracota juntos (demasiado contraste visual)
- No usar más de 3 colores activos en una misma sección
- No saturar — si algo se ve "gritón", bajarlo: añadir opacidad o cambiar al tono más oscuro
