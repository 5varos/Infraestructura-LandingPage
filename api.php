<?php
header('Content-Type: application/json');

// Cargar las clases directamente desde la carpeta clonada
require 'git_phpmailer/src/Exception.php';
require 'git_phpmailer/src/PHPMailer.php';
require 'git_phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$host = 'base_datos';
$user = 'root';
$password = 'rootpassword';
$dbname = 'registro_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a MariaDB']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    echo json_encode($users);
    exit;
}

if ($action === 'save') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? -1;
    $nombre = $conn->real_escape_string($data['nombre']);
    $email = $conn->real_escape_string($data['email']);
    $telefono = $conn->real_escape_string($data['telefono']);

    if ($id == -1) {
        $sql = "INSERT INTO usuarios (nombre, email, telefono) VALUES ('$nombre', '$email', '$telefono')";
    } else {
        $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($conn->query("DELETE FROM usuarios WHERE id=$id")) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}

if ($action === 'send_email') {
    $data = json_decode(file_get_contents('php://input'), true);
    $to = filter_var($data['to'] ?? '', FILTER_VALIDATE_EMAIL);
    $subject = strip_tags($data['subject'] ?? 'Notificación');
    $message = $data['message'] ?? '';

    if ($to && !empty($message)) {
        $mail = new PHPMailer(true);

        try {
            // Configuración SMTP (Ejemplo con Gmail)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'guero2948@gmail.com';
            $mail->Password   = 'bxky zvlb tomq jibw';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // Remitente y Destinatario
            $mail->setFrom('tu_correo@gmail.com', 'Sistema de Registro');
            $mail->addAddress($to);

            // Contenido
            $mail->isHTML(false);
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => "Error al enviar: {$mail->ErrorInfo}"]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos de correo no válidos']);
    }
    exit;
}
?>
