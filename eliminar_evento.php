<?php
require 'vendor/autoload.php';

session_start();

if (!isset($_SESSION['access_token'])) {
    die('No autenticado');
}

$client = new Google_Client();
$client->setAuthConfig('credenciales-new-test.json');
$client->setAccessToken($_SESSION['access_token']);

// Refrescar token si ha expirado
if ($client->isAccessTokenExpired()) {
    $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
    $_SESSION['access_token'] = $client->getAccessToken();
}

$service = new Google_Service_Calendar($client);

if (isset($_GET['event_id'])) {
    $eventId = $_GET['event_id'];
    $calendarId = 'primary'; // Usamos el calendario principal del usuario

    try {
        // Eliminar el evento
        $service->events->delete($calendarId, $eventId);
        echo "Evento eliminado exitosamente.";
    } catch (Exception $e) {
        echo "Error al eliminar el evento: " . $e->getMessage();
    }
} else {
    echo "Evento no encontrado.";
}
?>
