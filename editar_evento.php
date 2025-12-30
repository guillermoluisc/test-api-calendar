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
    //se obtiene el calendaario principal del usuario
    $calendarId = 'primary';

    // Recuperar el evento
    $event = $service->events->get($calendarId, $eventId);

    // Recuperar las fechas de inicio y fin y eliminar la zona horaria
    $start_date = $event->getStart()->getDateTime();
    $end_date = $event->getEnd()->getDateTime();

    // Formatear las fechas eliminando la zona horaria
    $start_date = new DateTime($start_date);
    $end_date = new DateTime($end_date);

    // Mostrar las fechas en el formato adecuado para input datetime-local
    $start_datetime = $start_date->format('Y-m-d\TH:i'); 
    $end_datetime = $end_date->format('Y-m-d\TH:i');

    // Aquí puedes permitir al usuario modificar los campos del evento (por ejemplo, título, descripción, etc.)

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Validación de fechas por que sino no funcionaba
        $start_datetime = $_POST['start_datetime'];
        $end_datetime = $_POST['end_datetime'];

        // Formatear correctamente las fechas para la API
        $start_datetime = new DateTime($start_datetime);
        $end_datetime = new DateTime($end_datetime);

        $event->setSummary($_POST['summary']);
        $event->setDescription($_POST['description']);
        $event->setLocation($_POST['location']);
        $event->setStart(new Google_Service_Calendar_EventDateTime([
            'dateTime' => $start_datetime->format(DateTime::ATOM),
            'timeZone' => $_POST['timezone']
        ]));
        $event->setEnd(new Google_Service_Calendar_EventDateTime([
            'dateTime' => $end_datetime->format(DateTime::ATOM),
            'timeZone' => $_POST['timezone']
        ]));

        try {
            //Actualizo el evento
            $updatedEvent = $service->events->update($calendarId, $event->getId(), $event);
            header('Location: create_event.php');
        } catch (Exception $e) {
            echo "Error al actualizar el evento: " . $e->getMessage();
        }
    }
} else {
    echo "Evento no encontrado.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Evento en Google Calendar</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Editar Evento</h1>

        <form method="POST">
            <label for="summary">Título del evento:</label>
            <input type="text" id="summary" name="summary" value="<?php echo $event->getSummary(); ?>" required><br>

            <label for="location">Ubicación:</label>
            <input type="text" id="location" name="location" value="<?php echo $event->getLocation(); ?>" required><br>

            <label for="description">Descripción:</label>
            <textarea id="description" name="description" required><?php echo $event->getDescription(); ?></textarea><br>

            <label for="start_datetime">Fecha de inicio (YYYY-MM-DDTHH:MM:SS):</label>
            <input type="datetime-local" id="start_datetime" name="start_datetime" value="<?php echo $start_datetime; ?>" required><br>

            <label for="end_datetime">Fecha de fin (YYYY-MM-DDTHH:MM:SS):</label>
            <input type="datetime-local" id="end_datetime" name="end_datetime" value="<?php echo $end_datetime; ?>" required><br>

            <label for="timezone">Zona horaria:</label>
            <select id="timezone" name="timezone" required>
                <option value="America/Argentina/Buenos_Aires" <?php echo $event->getStart()->getTimeZone() == 'America/Argentina/Buenos_Aires' ? 'selected' : ''; ?>>Argentina</option>
                <option value="Europe/Madrid" <?php echo $event->getStart()->getTimeZone() == 'Europe/Madrid' ? 'selected' : ''; ?>>España</option>
            </select><br>

            <button type="submit">Actualizar Evento</button>
        </form>
    </div>
</body>

</html>
