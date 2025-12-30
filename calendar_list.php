<?php
require 'vendor/autoload.php';
require_once 'conection.php';

session_start();

// Si no hay sesión activa, redirigir al login
if (!isset($_SESSION['user_email'])) {
    die('No autenticado');
}

// Verificar si el usuario cerró sesión
if (isset($_GET['logout'])) {
    unset($_SESSION['access_token']); // Eliminar token
    unset($_SESSION['user_email']); // Eliminar el email de la sesión
    session_destroy(); // Destruir la sesión
    header('Location: auth.php'); // Redirigir al login
    exit;
}

$email = $_SESSION['user_email'];

// Obtener los tokens desde la base de datos
$stmt = $conn->prepare("SELECT access_token, refresh_token FROM clientes WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $client = new Google_Client();
    $client->setAuthConfig('credenciales-new-test.json');
    $client->setAccessToken($user['access_token']);

    // Refrescar token si ha expirado
    if ($client->isAccessTokenExpired()) {
        $client->fetchAccessTokenWithRefreshToken($user['refresh_token']);
        $newAccessToken = $client->getAccessToken();
        $_SESSION['access_token'] = $newAccessToken;
        
        // Guardar el nuevo access token en la base de datos
        $updateStmt = $conn->prepare("UPDATE clientes SET access_token = ? WHERE email = ?");
        $updateStmt->bind_param('ss', $newAccessToken['access_token'], $email);
        $updateStmt->execute();
    }

    $service = new Google_Service_Calendar($client);
    $calendarList = $service->events->listEvents('primary', [
        'privateExtendedProperty' => 'company_tag=INMOVAR',
        'orderBy' => 'startTime',
        'singleEvents' => true,
    ]);

    foreach ($calendarList->getItems() as $event) {
        $start = $event->getStart()->getDateTime();
        if (empty($start)) {
            $start = $event->getStart()->getDate();
        } else {
            $start = (new DateTime($start))->format('d/m/Y H:i:s');
        }

        $end = $event->getEnd()->getDateTime();
        if (empty($end)) {
            $end = $event->getEnd()->getDate();
        } else {
            $end = (new DateTime($end))->format('d/m/Y H:i:s');
        }
        
        echo "Eventos: " . htmlspecialchars($event->getSummary()) . "<br>";
        echo "Fecha y Hora: Desde " . $start . " Hasta " . $end . "<br>";
        echo "<a href='editar_evento.php?event_id=" . urlencode($event->getId()) . "'>Editar</a> | ";
        echo "<a href='eliminar_evento.php?event_id=" . urlencode($event->getId()) . "' onclick='return confirm(\"¿Seguro que quieres eliminar este evento?\");'>Eliminar</a><br><br>";
    }

    // Mostrar el botón de cierre de sesión
    echo "<br><a href='?logout=true'>Cerrar sesión</a>";
} else {
    die('Usuario no encontrado.');
}
?>
