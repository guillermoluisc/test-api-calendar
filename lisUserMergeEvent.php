<?php
require 'vendor/autoload.php';
require_once 'conection.php';
session_start();
$users = "SELECT * FROM clientes";
$result = $conn->query($users);
$row = $result->fetch_all();

$calendar=[];

foreach($row as $r){
    $user = $r[2];
    $access_token = "SELECT access_token,refresh_token FROM clientes WHERE email = '$user'";
    $result = $conn->query($access_token);
    $row = $result->fetch_assoc();
    
    $_SESSION['access_token']=$row['access_token'];
    $client = new Google_Client();
    $client->setAuthConfig('credenciales-new-test.json');
    $client->setAccessToken($_SESSION['access_token']);
    
    // Refrescar token si ha expirado
    if ($client->isAccessTokenExpired()) {
        //esta es la funcion que se usa para obtener el token, dependiendo la version
        //puede generar incoveniente pero de momento funciona con las versiones que se mencionan
        //en el archivo adjunto versiones.txt
        $client->fetchAccessTokenWithRefreshToken($row['refresh_token']);
        $_SESSION['access_token'] = $client->getAccessToken();
    }
    
    $service = new Google_Service_Calendar($client);
    // Obtener la lista de calendarios
    //de esta manera se puede obtener solo aquellos que tengan la company_tag INMOVAR
    //en el listEvent se pueden pasar parametros para filtrar.
    $calendarList = $service->events->listEvents('primary', [
        'privateExtendedProperty' => 'company_tag=INMOVAR',
        'orderBy' => 'startTime',
        'singleEvents' => true,
    ]);
    echo $user = $r[1];
    echo "<br>";
    foreach ($calendarList->getItems() as $event) {
        // Obtener fecha y hora de inicio
        $start = $event->getStart()->getDateTime();
        if (empty($start)) {
            $start = $event->getStart()->getDate();
        } else {
            $start = (new DateTime($start))->format('d/m/Y H:i:s');
        }
    
        // Obtener fecha y hora de fin
        $end = $event->getEnd()->getDateTime();
        if (empty($end)) {
            $end = $event->getEnd()->getDate();
        } else {
            $end = (new DateTime($end))->format('d/m/Y H:i:s');
        }
        echo "Evento: " . htmlspecialchars($event->getSummary()) . "<br>";
        echo "Fecha y Hora: Desde " . $start . " Hasta " . $end . "<br>";
    
        // Enlaces para editar y eliminar el evento
        echo "<a href='editar_evento.php?event_id=" . urlencode($event->getId()) . "'>Editar</a> | ";
        echo "<a href='eliminar_evento.php?event_id=" . urlencode($event->getId()) . "' onclick='return confirm(\"¿Seguro que quieres eliminar este evento?\");'>Eliminar</a><br><br>";
    }
}