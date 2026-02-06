# 🚀 CONFIGURACIÓN DEL BACKEND - KOBALT GROWTH PARTNERS

## 📋 REQUISITOS

Para que los formularios funcionen correctamente, necesitas:

1. **Servidor Web con PHP**
   - PHP 7.4 o superior
   - Extensión `mail()` habilitada
   - Módulo `mod_rewrite` habilitado (Apache)

2. **Configuración de Email**
   - Servidor SMTP configurado
   - O servicio de email (SendGrid, Mailgun, etc.)

---

## ⚙️ CONFIGURACIÓN PASO A PASO

### 1. Configurar el Email Receptor

Edita el archivo `api/contact-handler.php` y cambia:

```php
$to_email = 'contact@kobaltgp.com'; // ← Cambia por tu email real
$from_email = 'noreply@kobaltgp.com'; // ← Cambia por tu dominio
```

### 2. Configurar Servidor SMTP (Recomendado)

Para mejor deliverability, usa un servicio SMTP profesional:

#### Opción A: PHPMailer (Recomendado)

```bash
composer require phpmailer/phpmailer
```

Luego modifica `contact-handler.php` para usar PHPMailer:

```php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // o tu servidor SMTP
    $mail->SMTPAuth = true;
    $mail->Username = 'tu-email@gmail.com';
    $mail->Password = 'tu-contraseña-app';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    // Destinatarios
    $mail->setFrom('noreply@kobaltgp.com', 'Kobalt Growth Partners');
    $mail->addAddress('contact@kobaltgp.com');
    $mail->addReplyTo($email, $name);
    
    // Contenido
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $email_body;
    
    $mail->send();
} catch (Exception $e) {
    error_log("Error: {$mail->ErrorInfo}");
}
```

#### Opción B: SendGrid API

```bash
composer require sendgrid/sendgrid
```

```php
$sendgrid = new \SendGrid('TU_API_KEY');
$email = new \SendGrid\Mail\Mail();
$email->setFrom("noreply@kobaltgp.com", "Kobalt Growth Partners");
$email->setSubject($subject);
$email->addTo("contact@kobaltgp.com");
$email->addContent("text/html", $email_body);

try {
    $response = $sendgrid->send($email);
} catch (Exception $e) {
    error_log('SendGrid Error: ' . $e->getMessage());
}
```

### 3. Configurar Base de Datos (Opcional)

Si quieres guardar los contactos en base de datos:

```sql
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    company VARCHAR(255),
    phone VARCHAR(50),
    service VARCHAR(100),
    budget VARCHAR(50),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Luego descomenta la sección de base de datos en `contact-handler.php` y configura:

```php
$pdo = new PDO('mysql:host=localhost;dbname=kobalt_db', 'tu_usuario', 'tu_contraseña');
```

### 4. Configurar Variables de Entorno

Crea un archivo `.env` (NO subir a Git):

```env
# Email Configuration
MAIL_TO=contact@kobaltgp.com
MAIL_FROM=noreply@kobaltgp.com
MAIL_FROM_NAME=Kobalt Growth Partners

# SMTP Configuration (si usas SMTP)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=tu-email@gmail.com
SMTP_PASS=tu-contraseña-app
SMTP_SECURE=tls

# Database Configuration (opcional)
DB_HOST=localhost
DB_NAME=kobalt_db
DB_USER=tu_usuario
DB_PASS=tu_contraseña

# Security
RECAPTCHA_SECRET_KEY=tu_clave_secreta
```

### 5. Agregar reCAPTCHA (Recomendado para producción)

1. Obtén las claves en: https://www.google.com/recaptcha/admin

2. Agrega en el HTML antes del botón submit:

```html
<div class="g-recaptcha" data-sitekey="TU_SITE_KEY"></div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
```

3. Valida en PHP:

```php
$recaptcha_secret = 'TU_SECRET_KEY';
$recaptcha_response = $_POST['g-recaptcha-response'];

$verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
$captcha_success = json_decode($verify);

if (!$captcha_success->success) {
    // reCAPTCHA falló
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Verificación reCAPTCHA falló']);
    exit();
}
```

---

## 🧪 TESTING LOCAL

### Opción 1: XAMPP (Windows/Mac/Linux)

1. Descarga XAMPP: https://www.apachefriends.org/
2. Instala y abre XAMPP Control Panel
3. Inicia Apache
4. Copia el proyecto a `C:\xampp\htdocs\kobalt\`
5. Accede a: `http://localhost/kobalt/`

### Opción 2: MAMP (Mac)

1. Descarga MAMP: https://www.mamp.info/
2. Copia el proyecto a `/Applications/MAMP/htdocs/kobalt/`
3. Inicia servidores
4. Accede a: `http://localhost:8888/kobalt/`

### Opción 3: PHP Built-in Server

```bash
cd c:/Users/henev/OneDrive/Documentos/GitHub/KGP
php -S localhost:8000
```

Accede a: `http://localhost:8000`

**NOTA:** El servidor built-in de PHP NO soporta `.htaccess`. Para testing completo usa XAMPP/MAMP.

---

## 📧 CONFIGURAR GMAIL PARA SMTP

1. Habilita "Verificación en 2 pasos" en tu cuenta Google
2. Ve a: https://myaccount.google.com/apppasswords
3. Genera una "Contraseña de aplicación"
4. Usa esa contraseña en la configuración SMTP

---

## 🔒 SEGURIDAD EN PRODUCCIÓN

### 1. Proteger archivos sensibles

Agrega a `.gitignore`:
```
.env
api/config.php
vendor/
*.log
```

### 2. Validación adicional

- Implementar rate limiting (máximo 5 envíos por IP por hora)
- Agregar honeypot fields (campos ocultos para detectar bots)
- Validar longitud máxima de campos
- Sanitizar TODOS los inputs

### 3. Monitoreo

- Configurar logs de errores
- Implementar alertas por email
- Usar herramientas como Sentry para tracking de errores

---

## 🌐 DESPLIEGUE EN PRODUCCIÓN

### Hosting Recomendados:

1. **SiteGround** - Excelente para PHP/WordPress
2. **DigitalOcean** - VPS con control total
3. **Vercel + Serverless Functions** - Para formularios sin PHP
4. **Netlify Forms** - Alternativa sin backend

### Checklist de Despliegue:

- [ ] Cambiar URLs de `localhost` a dominio real
- [ ] Configurar SSL/HTTPS
- [ ] Actualizar `$to_email` en contact-handler.php
- [ ] Configurar SMTP con credenciales reales
- [ ] Habilitar reCAPTCHA
- [ ] Configurar base de datos (si se usa)
- [ ] Probar formularios en producción
- [ ] Configurar Google Analytics
- [ ] Configurar Google Search Console
- [ ] Crear sitemap.xml
- [ ] Crear robots.txt

---

## 📊 ALTERNATIVA SIN PHP: FORMSPREE

Si no quieres configurar backend PHP, usa Formspree:

1. Regístrate en: https://formspree.io/
2. Crea un nuevo form
3. Cambia el action del form:

```html
<form action="https://formspree.io/f/TU_FORM_ID" method="POST">
    <!-- campos del formulario -->
</form>
```

4. Formspree manejará todo automáticamente

---

## 🎯 GOOGLE ANALYTICS

Agrega antes del `</head>` en todas las páginas:

```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

---

## 📝 SITEMAP.XML

Crea `sitemap.xml` en la raíz:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://kobaltgp.com/</loc>
        <lastmod>2024-01-01</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>https://kobaltgp.com/pages/servicios.html</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>https://kobaltgp.com/pages/portfolio.html</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>https://kobaltgp.com/pages/contacto.html</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
</urlset>
```

---

## 🤖 ROBOTS.TXT

Crea `robots.txt` en la raíz:

```
User-agent: *
Allow: /
Disallow: /api/
Disallow: /vendor/
Disallow: /*.log$

Sitemap: https://kobaltgp.com/sitemap.xml
```

---

## ✅ VERIFICACIÓN

Prueba que todo funcione:

1. ✅ Formulario envía emails correctamente
2. ✅ Email de confirmación llega al usuario
3. ✅ Datos se guardan en BD (si aplica)
4. ✅ reCAPTCHA funciona
5. ✅ URLs limpias funcionan
6. ✅ HTTPS activo
7. ✅ Compresión GZIP activa
8. ✅ Cache headers configurados

---

## 🆘 SOPORTE

Si tienes problemas:

1. Revisa los logs de PHP: `/var/log/apache2/error.log`
2. Revisa los logs del navegador (F12 > Console)
3. Verifica que PHP mail() esté habilitado: `php -i | grep mail`
4. Prueba el formulario con herramientas como Postman

---

## 📞 CONTACTO DIRECTO

Si prefieres no configurar backend, los visitantes pueden contactar por:

- ✅ WhatsApp: +584121104491 (ya configurado)
- ✅ Email directo: contact@kobaltgp.com
- ✅ Redes sociales (enlaces en footer)

---

**¡El sitio está listo para recibir contactos!** 🎉
