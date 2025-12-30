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

// Recibir datos del formulario
$summary = $_POST['summary'];
$location = $_POST['location'];
$description = $_POST['description'];
$start_date = $_POST['start_date'];
$start_time = $_POST['start_time'];
$end_date = $_POST['end_date'];
$end_time = $_POST['end_time'];
$timezone = $_POST['timezone'];
//De momento se registran solo los de INMOVAR desde esta api
//extendedProperties.private.company_tag object	Son propiedades privadas de la
//copia del evento que aparece en este calendario.	admite escritura
$tag = 'INMOVAR';

// Combinar fecha y hora en un formato adecuado para que calendar lo entienda
$start_datetime = $start_date . 'T' . $start_time . ':00';
$end_datetime = $end_date . 'T' . $end_time . ':00';

$event = new Google_Service_Calendar_Event([
    'summary' => $summary,
    'location' => $location,
    'description' => $description,
    'start' => [
        'dateTime' => $start_datetime,
        'timeZone' => $timezone
    ],
    'end' => [
        'dateTime' => $end_datetime,
        'timeZone' => $timezone
    ],
    'extendedProperties' => [
        'private' => [
            'company_tag' => $tag
        ]
    ]
]);

$calendarId = 'primary'; // Calendario principal del usuario
$event = $service->events->insert($calendarId, $event);

//boton de ver en calendar. por si se quiere redirigir a calendar directamente
// echo "Evento creado: <a href='{$event->htmlLink}'>Ver en Google Calendar</a>";
header('Location: create_event.php');
?>
