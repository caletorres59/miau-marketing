# Composición y layout — MiauMarketing

> El layout de este sitio se inspira en revistas editoriales y piezas de arte,
> no en plantillas de SaaS ni landing pages de startup.
> La composición es parte del mensaje.

## El principio del "respiro"

Cada sección necesita espacio para existir.
- `padding` vertical de secciones: mínimo `6rem` (`py-24`), idealmente `8rem–10rem` (`py-32 py-40`)
- Entre el título y el primer párrafo: al menos `1.5rem` de gap
- Entre bloques de contenido dentro de una sección: `3rem–4rem`
- El espacio vacío no es "espacio perdido" — es silencio que hace que lo demás se lea mejor

## Grid y columnas

### Estructura base
- Grid de 12 columnas con gutter de `1.5rem` (24px)
- En móvil: 4 columnas, gutter `1rem`
- Contenedor máximo: `1280px` centrado — nunca full-bleed de texto

### Layouts típicos por sección

**Hero**
```
| 8 cols texto (left) | 4 cols imagen / vacío (right) |
o bien:
| texto centrado en 7 cols (push 2.5) | sin imagen, solo tipografía grande |
```

**Servicios**
```
| label + título (3 cols) | descripción en 2 cols | 3 cards en 7 cols |
o bien:
| 3 cards en row (4+4+4) con mucho gap entre ellas |
```

**Portafolio**
```
| grid masonry 2 cols o 3 cols | imágenes de tamaños variados |
No es una cuadrícula uniforme — varía la altura para sentirse editorial
```

**Testimonios**
```
| cita grande centrada (6 cols) | foto pequeña + nombre al pie |
No en carousel agresivo — scroll o fade suave |
```

**Stats**
```
| números muy grandes (Playfair) | label debajo en DM Sans pequeño |
4 stats en row, con mucho espacio entre ellos |
```

## Ritmo visual por página

La página completa debe tener un ritmo de **contracción y expansión**:
```
[Sección amplia — mucho espacio, tipografía grande]
  ↓
[Sección densa — grid de cards, más contenido]
  ↓
[Sección amplia de nuevo — cita, imagen grande, respiro]
  ↓
[Sección de acción — CTA con fondo oscuro o terracota]
```

Nunca dos secciones densas seguidas sin una pausa visual entre ellas.

## Jerarquía visual dentro de cada sección

1. **Label de sección** — pequeño, uppercase, color muted o terracota
2. **Título** — grande, Playfair, dominante
3. **Subtítulo o intro** — DM Sans light, amplio line-height
4. **Contenido principal** — cards, texto, imágenes
5. **CTA o link** — con espacio propio, no pegado al contenido

## Asimetría editorial

El diseño no tiene que ser perfectamente simétrico para sentirse limpio:
- Alternar secciones entre imagen-izquierda/texto-derecha y texto-izquierda/imagen-derecha
- Algunos títulos pueden "romper" la caja de contenido (overflow intencional)
- Una imagen puede ser más grande que su columna y superponerse sutilmente a la siguiente
- Las cards no tienen que tener todas la misma altura — dejar que el contenido respire

## Divisores entre secciones

- Preferir **espacio vacío** sobre líneas horizontales
- Si se usa una línea: `border-color: #E8D9C4` (arena), grosor `1px`
- Si se usa un cambio de fondo: transición de `#FBF7F0` a `#E8D9C4` — ambos cálidos
- No usar separadores geométricos (zig-zag, waves SVG) — rompen el tono editorial

## Mobile

- En mobile el layout es columna única, sin excepciones
- El espacio vertical se reduce pero no desaparece: mínimo `py-16` (4rem) en secciones
- Las imágenes en mobile pueden ir al tope de la sección antes del texto
- El texto base en mobile: `1rem`, nunca menor
- Los títulos reducen con `clamp()` — no se quiebran en dos líneas si el clamp está bien hecho

## Ejemplos de lo que NO es este layout

- Secciones con fondos de gradiente de colores llamativos separando bloques
- Cards con borde redondeado excesivo (>12px) o sombras muy pronunciadas
- Íconos gigantes de Fontawesome en cada feature de servicios
- Animaciones que "matan" el contenido mientras cargan (loaders pesados)
- Textos centrados en toda la página — solo en secciones específicas (hero, citas, CTA)
- Más de 3 columnas en mobile
