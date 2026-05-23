# Motion & Animaciones — MiauMarketing

> El movimiento en este sitio tiene una sola regla: **debe sentirse como respirar**.
> Nada es brusco. Nada sorprende de forma negativa. Todo llega suave y se va suave.

## Principio general

**Cinematográfico, no interactivo.**
El usuario no "activa" efectos — los efectos acompañan su lectura.
La animación es parte del ritmo editorial, no un showcase técnico.

## Duraciones estándar

| Tipo de animación       | Duración  | Easing                       |
|-------------------------|-----------|------------------------------|
| Fade in de sección      | 0.8s–1.2s | `ease-out` / `power2.out`    |
| Entrada de texto (hero) | 1.0s–1.4s | `power3.out`                 |
| Hover en botón          | 0.35s     | `ease`                       |
| Hover en card           | 0.4s      | `ease`                       |
| Transición de página    | 0.6s      | `power2.inOut`               |
| Marquee / logo scroll   | 30s–40s   | `linear` (infinito, lento)   |
| Contador numérico       | 1.5s–2s   | `power2.out`                 |
| Parallax sutil          | continuo  | vinculado al scroll, 0.2–0.4 |

**Regla de oro**: si tienes que elegir entre "¿muy rápido o muy lento?", elige más lento.

## Tipos de animación permitidos

### Fade + translate (la base)
El 80% de las entradas de elementos son fade + movimiento vertical sutil.
```js
// GSAP — ejemplo
gsap.from(el, {
  opacity: 0,
  y: 30,        // sube 30px — nunca más de 40px
  duration: 1.0,
  ease: 'power2.out',
  scrollTrigger: { ... }
})
```

### Stagger en listas / grids
Cuando hay varios elementos del mismo tipo (cards, logos, servicios), entran en cascada.
```js
gsap.from(items, {
  opacity: 0,
  y: 24,
  duration: 0.9,
  stagger: 0.12,   // 120ms entre cada uno — suave, no mecánico
  ease: 'power2.out'
})
```

### Reveal de título (editorial)
Para el hero u otros títulos grandes: las palabras o líneas aparecen como si se "descubrieran".
```js
// Opción 1: línea por línea con SplitText (GSAP plugin) si está disponible
// Opción 2: envolver cada línea en un div overflow:hidden y animar translateY
gsap.from(lines, {
  yPercent: 100,
  duration: 1.1,
  stagger: 0.08,
  ease: 'power3.out'
})
```

### Parallax sutil en imágenes
Las imágenes se mueven ligeramente más lento que el scroll (0.15–0.3 del speed).
```js
gsap.to(image, {
  yPercent: -15,
  ease: 'none',
  scrollTrigger: {
    trigger: section,
    start: 'top bottom',
    end: 'bottom top',
    scrub: true
  }
})
```

### Hover en cards y botones
```css
/* Card */
.card {
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 40px rgba(28, 21, 16, 0.1);
}

/* Botón primario */
.btn-primary {
  transition: background-color 0.35s ease, transform 0.2s ease;
}
.btn-primary:hover {
  background-color: #5C2433; /* terracota → vino */
  transform: translateY(-2px);
}
```

## Lo que NO hacer en motion

- **No** usar `bounce` o `elastic` easing — demasiado juguetón para este tono
- **No** animar más de 3 propiedades al mismo tiempo en un elemento
- **No** hacer scroll hijacking (bloquear el scroll del usuario para controlar)
- **No** animaciones de entrada con `scale` exagerado (>1.05 se siente raro)
- **No** transiciones de menos de 0.2s en elementos visuales grandes
- **No** loops infinitos parpadeantes o que generen distracción constante
- **No** parallax agresivo (>30% del desplazamiento) — marea y distrae

## Cursor personalizado

El cursor custom (ver `assets/js/modules/cursor.js`) debe:
- Ser un círculo pequeño (8–12px) en color `#B8603D` terracota con `mix-blend-mode: multiply`
- Crecer suavemente (a ~36px) al pasar sobre links y botones — transición 0.25s ease
- Colapsar suave al salir — misma duración
- En móvil: desactivar completamente (usar cursor nativo)

## Scroll behavior

```css
html {
  scroll-behavior: smooth;
}
```

Complementar con `ScrollTrigger` de GSAP para efectos vinculados al scroll.
El scroll no debe sentirse brusco — si el sitio se siente "tembloroso" al scrollear, revisar
si hay demasiados `ScrollTrigger` activos al mismo tiempo.
