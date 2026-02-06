# 🚀 Kobalt Growth Partners - Website

Sitio web profesional y moderno para Kobalt Growth Partners, una empresa de consultoría estratégica enfocada en el crecimiento empresarial.

## 📋 Características

### ✨ Diseño y Funcionalidades

- **Diseño Responsive**: Totalmente adaptable a dispositivos móviles, tablets y desktop
- **Modo Oscuro/Claro**: Toggle para cambiar entre temas con persistencia en localStorage
- **Animaciones Suaves**: Efectos de scroll, fade-in y transiciones fluidas
- **Navegación Intuitiva**: Menú fijo con smooth scroll y menú móvil hamburguesa
- **Formulario de Contacto**: Con validación y sistema de notificaciones
- **Optimización de Rendimiento**: Lazy loading y debouncing en eventos de scroll

### 🎨 Tecnologías Utilizadas

- **HTML5**: Estructura semántica y accesible
- **CSS3**: Estilos personalizados con variables CSS
- **Tailwind CSS**: Framework CSS utility-first (vía CDN)
- **JavaScript Vanilla**: Funcionalidad interactiva sin dependencias
- **Google Fonts**: Tipografía Montserrat (400 y 800)

### 🎨 Paleta de Colores

- **Claro**: `#F1F1F1` - Fondo modo claro
- **Oscuro**: `#161616` - Fondo modo oscuro
- **Gradientes**: Azul (#3B82F6), Púrpura (#8B5CF6), Rosa (#EC4899)

### 📁 Estructura del Proyecto

```
KGP/
├── index.html          # Página principal
├── css/
│   └── styles.css      # Estilos personalizados
├── js/
│   └── main.js         # Funcionalidad JavaScript
├── png/                # Logos y recursos
│   ├── COMPLETE-LOGO-BLACK.png
│   ├── COMPLETE-LOGO-WHITE.png
│   ├── ICON-WHITOUT-TEXT-BLACK.png
│   ├── ICON-WHITOUT-TEXT-WHITE.png
│   ├── LOGO-FRASE-BLACK.png
│   ├── LOGO-FRASE-WHITE.png
│   ├── LOGO-ICON-UPBLACK.png
│   └── LOGO-ICON-UPWHITE.png
└── README.md           # Este archivo
```

## 🚀 Cómo Usar

### Opción 1: Abrir Directamente
1. Navega a la carpeta del proyecto
2. Haz doble clic en `index.html`
3. El sitio se abrirá en tu navegador predeterminado

### Opción 2: Servidor Local (Recomendado)

**Con Python:**
```bash
# Python 3
python -m http.server 8000

# Python 2
python -m SimpleHTTPServer 8000
```

**Con Node.js (http-server):**
```bash
npx http-server -p 8000
```

**Con PHP:**
```bash
php -S localhost:8000
```

Luego abre tu navegador en: `http://localhost:8000`

### Opción 3: Live Server (VS Code)
1. Instala la extensión "Live Server" en VS Code
2. Haz clic derecho en `index.html`
3. Selecciona "Open with Live Server"

## 📱 Secciones del Sitio

1. **Hero Section**: Presentación impactante con animaciones de fondo
2. **Servicios**: Grid de 6 servicios principales con iconos y descripciones
3. **Nosotros**: Información de la empresa con estadísticas animadas
4. **Portfolio**: Casos de éxito con resultados destacados
5. **Testimonios**: Opiniones de clientes satisfechos
6. **CTA Section**: Llamado a la acción con gradientes
7. **Contacto**: Formulario funcional e información de contacto
8. **Footer**: Enlaces rápidos y redes sociales

## 🎯 Funcionalidades JavaScript

- **Theme Toggle**: Cambio entre modo claro/oscuro
- **Mobile Menu**: Menú hamburguesa responsive
- **Smooth Scroll**: Navegación suave entre secciones
- **Scroll Animations**: Elementos que aparecen al hacer scroll
- **Counter Animation**: Números que se animan al entrar en viewport
- **Form Validation**: Validación de formulario de contacto
- **Navbar Shadow**: Sombra que aparece al hacer scroll
- **Active Link**: Resaltado del enlace de navegación activo

## 🎨 Personalización

### Cambiar Colores
Edita las variables en `css/styles.css`:
```css
:root {
    --kobalt-light: #F1F1F1;
    --kobalt-dark: #161616;
}
```

### Modificar Contenido
Edita directamente el archivo `index.html` para cambiar textos, imágenes o secciones.

### Ajustar Animaciones
Modifica las clases de animación en `css/styles.css` o los tiempos en `js/main.js`.

## 📊 Optimizaciones Implementadas

- ✅ Lazy loading de imágenes
- ✅ Debouncing en eventos de scroll
- ✅ Intersection Observer para animaciones
- ✅ CSS optimizado con Tailwind
- ✅ Fuentes cargadas de forma asíncrona
- ✅ Transiciones suaves con GPU acceleration

## 🌐 Compatibilidad

- ✅ Chrome/Edge (últimas versiones)
- ✅ Firefox (últimas versiones)
- ✅ Safari (últimas versiones)
- ✅ Dispositivos móviles (iOS/Android)

## 📝 Notas de Desarrollo

- El sitio usa Tailwind CSS vía CDN para desarrollo rápido
- Para producción, considera compilar Tailwind para reducir el tamaño
- Los logos se cargan dinámicamente según el tema activo
- El formulario de contacto simula el envío (conectar con backend real)

## 🔧 Próximas Mejoras Sugeridas

- [ ] Integrar con backend para formulario de contacto
- [ ] Añadir más casos de estudio en Portfolio
- [ ] Implementar blog/noticias
- [ ] Añadir animaciones más complejas con GSAP
- [ ] Optimizar imágenes (WebP, lazy loading avanzado)
- [ ] Implementar PWA (Progressive Web App)
- [ ] Añadir analytics (Google Analytics/Plausible)
- [ ] Implementar SEO avanzado

## 👨‍💻 Desarrollo

Desarrollado con las mejores prácticas de desarrollo web moderno:
- Código limpio y comentado
- Estructura modular
- Responsive design first
- Accesibilidad (ARIA labels)
- Performance optimizado

## 📄 Licencia

© 2024 Kobalt Growth Partners. Todos los derechos reservados.

---

**¿Necesitas ayuda?** Contacta a contact@kobaltgp.com
