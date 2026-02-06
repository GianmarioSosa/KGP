# 📸 GUÍA PASO A PASO: CÓMO AGREGAR IMÁGENES AL SITIO

Esta guía te ayudará a integrar tus imágenes reales en el sitio web de Kobalt Growth Partners.

---

## 🗂️ PASO 1: CREAR LA ESTRUCTURA DE CARPETAS

Abre tu terminal en la carpeta del proyecto y ejecuta:

```bash
mkdir images
mkdir images\services
mkdir images\team
mkdir images\portfolio
mkdir images\maps
```

O créalas manualmente:
```
KGP/
└── images/
    ├── services/
    ├── team/
    ├── portfolio/
    └── maps/
```

---

## 📥 PASO 2: COLOCAR TUS IMÁGENES

Coloca cada imagen en su carpeta correspondiente con estos nombres:

### Carpeta `images/services/`
- `estrategia-digital.jpg` (800x600px)
- `growth-marketing.jpg` (800x600px)
- `expansion-global.jpg` (800x600px)

### Carpeta `images/team/`
- `team-ceo.jpg` (400x400px)
- `team-cto.jpg` (400x400px)
- `team-cmo.jpg` (400x400px)

### Carpeta `images/portfolio/`
- `portfolio-ecommerce.jpg` (1200x800px)
- `portfolio-fintech.jpg` (1200x800px)
- `portfolio-saas.jpg` (1200x800px)

### Carpeta `images/maps/`
- `mapa-global.png` (1400x600px)

---

## 🔧 PASO 3: ACTUALIZAR EL HTML

### Para pages/servicios.html

**Busca este código (aparece 3 veces):**
```html
<div class="image-placeholder">
    <div class="placeholder-content">
        <svg class="w-24 h-24 text-blue-500">...</svg>
        <p class="mt-4 text-sm">📸 Imagen sugerida:...</p>
    </div>
</div>
```

**Reemplázalo por:**

**Primera imagen (Estrategia Digital):**
```html
<img src="../images/services/estrategia-digital.jpg" 
     alt="Estrategia Digital Dashboard" 
     class="w-full h-full object-cover rounded-xl shadow-2xl">
```

**Segunda imagen (Growth Marketing):**
```html
<img src="../images/services/growth-marketing.jpg" 
     alt="Growth Marketing Analytics" 
     class="w-full h-full object-cover rounded-xl shadow-2xl">
```

**Tercera imagen (Expansión Global):**
```html
<img src="../images/services/expansion-global.jpg" 
     alt="Expansión Global Network" 
     class="w-full h-full object-cover rounded-xl shadow-2xl">
```

---

### Para pages/nosotros.html

**Busca este código (aparece 3 veces en la sección de equipo):**
```html
<div class="image-placeholder team-photo">
    <div class="placeholder-content">
        <svg class="w-24 h-24">...</svg>
        <p class="mt-4 text-xs">📸 Foto profesional...</p>
    </div>
</div>
```

**Reemplázalo por:**

**Foto CEO:**
```html
<img src="../images/team/team-ceo.jpg" 
     alt="CEO Kobalt Growth Partners" 
     class="w-full h-full object-cover">
```

**Foto CTO:**
```html
<img src="../images/team/team-cto.jpg" 
     alt="CTO Kobalt Growth Partners" 
     class="w-full h-full object-cover">
```

**Foto CMO:**
```html
<img src="../images/team/team-cmo.jpg" 
     alt="CMO Kobalt Growth Partners" 
     class="w-full h-full object-cover">
```

---

### Para pages/portfolio.html

**Busca este código (aparece 3 veces):**
```html
<div class="image-placeholder portfolio-image">
    <div class="placeholder-content">
        <svg class="w-24 h-24">...</svg>
        <p class="mt-4 text-sm">📸 Imagen sugerida:...</p>
    </div>
</div>
```

**Reemplázalo por:**

**Caso E-Commerce:**
```html
<img src="../images/portfolio/portfolio-ecommerce.jpg" 
     alt="Caso de Éxito E-Commerce" 
     class="w-full h-full object-cover rounded-xl">
```

**Caso Fintech:**
```html
<img src="../images/portfolio/portfolio-fintech.jpg" 
     alt="Caso de Éxito Fintech" 
     class="w-full h-full object-cover rounded-xl">
```

**Caso SaaS:**
```html
<img src="../images/portfolio/portfolio-saas.jpg" 
     alt="Caso de Éxito SaaS" 
     class="w-full h-full object-cover rounded-xl">
```

---

### Para pages/contacto.html

**Busca este código:**
```html
<div class="image-placeholder map-placeholder animate-on-scroll">
    <div class="placeholder-content">
        <svg class="w-32 h-32">...</svg>
        <p class="mt-4">📸 Imagen sugerida: Mapa mundial...</p>
    </div>
</div>
```

**Reemplázalo por:**
```html
<img src="../images/maps/mapa-global.png" 
     alt="Presencia Global Kobalt" 
     class="w-full h-full object-contain rounded-xl">
```

---

## 🎨 OPTIMIZACIÓN DE IMÁGENES (OPCIONAL)

### Antes de subir las imágenes, optimízalas:

**Opción 1: Herramientas Online**
- TinyPNG (tinypng.com) - Compresión sin pérdida
- Squoosh (squoosh.app) - Optimizador de Google
- Compressor.io - Compresión inteligente

**Opción 2: Herramientas de Línea de Comandos**
```bash
# Con ImageMagick
magick convert input.jpg -quality 85 -resize 1200x800 output.jpg

# Con Node.js (sharp)
npm install -g sharp-cli
sharp -i input.jpg -o output.jpg --quality 85
```

### Tamaños Recomendados:
- Servicios: ~200-300KB por imagen
- Team: ~100-150KB por imagen
- Portfolio: ~300-400KB por imagen
- Mapa: ~200KB

---

## 🔍 VERIFICACIÓN POST-INTEGRACIÓN

Después de agregar las imágenes, verifica:

### ✅ Checklist Visual
- [ ] Las imágenes se cargan correctamente
- [ ] Se ven bien en modo claro
- [ ] Se ven bien en modo oscuro
- [ ] Son responsive en móvil
- [ ] Los efectos 3D funcionan
- [ ] No hay imágenes rotas
- [ ] Los alt texts son descriptivos

### ✅ Checklist Técnico
- [ ] Rutas de imágenes correctas
- [ ] Nombres de archivo coinciden
- [ ] Extensiones correctas (.jpg, .png)
- [ ] Tamaños optimizados
- [ ] Carga rápida (< 3 segundos)

---

## 🎯 EJEMPLO COMPLETO

### Antes (Placeholder):
```html
<div class="image-3d-container">
    <div class="image-placeholder">
        <div class="placeholder-content">
            <svg class="w-24 h-24 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <p class="mt-4 text-sm">📸 Imagen sugerida: Dashboard de analytics...</p>
        </div>
    </div>
</div>
```

### Después (Con Imagen Real):
```html
<div class="image-3d-container">
    <img src="../images/services/estrategia-digital.jpg" 
         alt="Dashboard de Estrategia Digital" 
         class="w-full h-full object-cover rounded-xl shadow-2xl"
         loading="lazy">
</div>
```

---

## 💡 TIPS ADICIONALES

### Si la imagen se ve muy oscura en modo oscuro:
```html
<img src="..." 
     alt="..." 
     class="w-full h-full object-cover rounded-xl shadow-2xl dark:brightness-90">
```

### Si quieres efecto de zoom al hover:
```html
<img src="..." 
     alt="..." 
     class="w-full h-full object-cover rounded-xl shadow-2xl transition-transform duration-300 hover:scale-110">
```

### Para imágenes con transparencia (PNG):
```html
<img src="..." 
     alt="..." 
     class="w-full h-full object-contain rounded-xl">
```
(Nota: usa `object-contain` en lugar de `object-cover`)

---

## 🚨 SOLUCIÓN DE PROBLEMAS

### Problema: Imagen no se muestra
**Solución:**
1. Verifica que la ruta sea correcta
2. Verifica que el nombre del archivo coincida exactamente
3. Verifica que la extensión sea correcta (.jpg vs .jpeg)

### Problema: Imagen se ve distorsionada
**Solución:**
- Usa `object-cover` para llenar el espacio
- Usa `object-contain` para mantener proporciones
- Ajusta las dimensiones del contenedor si es necesario

### Problema: Imagen muy pesada
**Solución:**
1. Comprime la imagen con TinyPNG
2. Reduce las dimensiones si son muy grandes
3. Convierte a WebP para mejor compresión

---

## 🎬 RESULTADO FINAL

Una vez agregadas todas las imágenes, tendrás:

✨ Un sitio web completamente profesional
✨ Imágenes reales en lugar de placeholders
✨ Efectos 3D funcionando perfectamente
✨ Experiencia visual impactante
✨ Listo para mostrar a clientes

---

## 📞 ¿NECESITAS AYUDA?

Si tienes problemas integrando las imágenes:

1. Verifica que las rutas sean correctas (`../images/...`)
2. Asegúrate de que los nombres coincidan exactamente
3. Revisa la consola del navegador (F12) para errores
4. Compara con los ejemplos de este documento

---

**¡Éxito con tu proyecto Kobalt Growth Partners!** 🚀
