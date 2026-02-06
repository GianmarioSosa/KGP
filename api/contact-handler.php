<?php
/**
 * Kobalt Growth Partners - Contact Form Handler
 * Procesa formularios de contacto y envía emails
 */

// Configuración de headers para CORS y JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejo de preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Solo aceptar POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

// Configuración de email
$to_email = 'contact@kobaltgp.com'; // Cambiar por el email real
$from_email = 'noreply@kobaltgp.com';
$from_name = 'Kobalt Growth Partners - Formulario Web';

// Obtener datos del formulario
$data = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, intentar obtener de POST normal
if (!$data) {
    $data = $_POST;
}

// Validación de campos requeridos
$required_fields = ['name', 'email', 'message'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Campos requeridos faltantes: ' . implode(', ', $missing_fields)
    ]);
    exit();
}

// Sanitizar datos
$name = htmlspecialchars(strip_tags(trim($data['name'])));
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$company = isset($data['company']) ? htmlspecialchars(strip_tags(trim($data['company']))) : 'No especificada';
$phone = isset($data['phone']) ? htmlspecialchars(strip_tags(trim($data['phone']))) : 'No especificado';
$service = isset($data['service']) ? htmlspecialchars(strip_tags(trim($data['service']))) : 'No especificado';
$budget = isset($data['budget']) ? htmlspecialchars(strip_tags(trim($data['budget']))) : 'No especificado';
$message = htmlspecialchars(strip_tags(trim($data['message'])));

// Validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Email inválido'
    ]);
    exit();
}

// Protección anti-spam básica
$spam_keywords = ['viagra', 'cialis', 'casino', 'lottery', 'prize'];
$message_lower = strtolower($message);
foreach ($spam_keywords as $keyword) {
    if (strpos($message_lower, $keyword) !== false) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Mensaje detectado como spam'
        ]);
        exit();
    }
}

// Preparar el email
$subject = "Nuevo contacto desde Kobalt GP - $name";

// Crear el cuerpo del email en HTML
$email_body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #3B82F6, #8B5CF6); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .field { margin-bottom: 20px; padding: 15px; background: white; border-left: 4px solid #3B82F6; border-radius: 5px; }
        .field-label { font-weight: bold; color: #3B82F6; margin-bottom: 5px; }
        .field-value { color: #333; }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #ddd; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🚀 Nuevo Contacto - Kobalt Growth Partners</h1>
        </div>
        <div class='content'>
            <div class='field'>
                <div class='field-label'>👤 Nombre:</div>
                <div class='field-value'>$name</div>
            </div>
            
            <div class='field'>
                <div class='field-label'>📧 Email:</div>
                <div class='field-value'><a href='mailto:$email'>$email</a></div>
            </div>
            
            <div class='field'>
                <div class='field-label'>🏢 Empresa:</div>
                <div class='field-value'>$company</div>
            </div>
            
            <div class='field'>
                <div class='field-label'>📱 Teléfono:</div>
                <div class='field-value'>$phone</div>
            </div>
            
            <div class='field'>
                <div class='field-label'>🎯 Servicio de Interés:</div>
                <div class='field-value'>$service</div>
            </div>
            
            <div class='field'>
                <div class='field-label'>💰 Presupuesto Estimado:</div>
                <div class='field-value'>$budget</div>
            </div>
            
            <div class='field'>
                <div class='field-label'>💬 Mensaje:</div>
                <div class='field-value'>" . nl2br($message) . "</div>
            </div>
            
            <div class='footer'>
                <p>Este mensaje fue enviado desde el formulario de contacto de Kobalt Growth Partners</p>
                <p>Fecha: " . date('d/m/Y H:i:s') . "</p>
            </div>
        </div>
    </div>
</body>
</html>
";

// Headers del email
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: $from_name <$from_email>\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Enviar email
$mail_sent = mail($to_email, $subject, $email_body, $headers);

// Guardar en base de datos (opcional - descomentar si se usa)
/*
try {
    $pdo = new PDO('mysql:host=localhost;dbname=kobalt_db', 'username', 'password');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("
        INSERT INTO contacts (name, email, company, phone, service, budget, message, created_at) 
        VALUES (:name, :email, :company, :phone, :service, :budget, :message, NOW())
    ");
    
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':company' => $company,
        ':phone' => $phone,
        ':service' => $service,
        ':budget' => $budget,
        ':message' => $message
    ]);
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
}
*/

// Enviar email de confirmación al usuario
$user_subject = "Gracias por contactar a Kobalt Growth Partners";
$user_body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #3B82F6, #8B5CF6); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .button { display: inline-block; padding: 15px 30px; background: linear-gradient(135deg, #3B82F6, #8B5CF6); color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>¡Gracias por contactarnos, $name!</h1>
        </div>
        <div class='content'>
            <p>Hemos recibido tu mensaje y nuestro equipo lo revisará pronto.</p>
            <p>Nos pondremos en contacto contigo en las próximas 24 horas hábiles.</p>
            <p>Mientras tanto, te invitamos a:</p>
            <ul>
                <li>Explorar nuestro <a href='https://kobaltgp.com/pages/portfolio.html'>Portfolio de casos de éxito</a></li>
                <li>Conocer más sobre nuestros <a href='https://kobaltgp.com/pages/servicios.html'>Servicios</a></li>
                <li>Seguirnos en redes sociales</li>
            </ul>
            <p style='margin-top: 30px;'><strong>Tu mensaje:</strong><br>" . nl2br($message) . "</p>
            <p style='margin-top: 30px; color: #666; font-size: 14px;'>
                Si no solicitaste este contacto, por favor ignora este email.
            </p>
        </div>
    </div>
</body>
</html>
";

$user_headers = "MIME-Version: 1.0\r\n";
$user_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$user_headers .= "From: $from_name <$from_email>\r\n";

mail($email, $user_subject, $user_body, $user_headers);

// Respuesta
if ($mail_sent) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => '¡Mensaje enviado con éxito! Nos pondremos en contacto pronto.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al enviar el mensaje. Por favor, intenta nuevamente o contáctanos directamente.'
    ]);
}

// Log para debugging (opcional)
error_log("Contact form submission from: $name ($email)");
?>
