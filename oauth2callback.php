<?php
// Se cargan las dependencias necesarias para usar las librerías de Google.
require 'vendor/autoload.php';
// Se incluye la conexión a la base de datos.
require_once 'conection.php';
// Se inicia una sesión PHP para poder almacenar información del usuario entre solicitudes.
require_once 'client.php';

session_start();


// Verificar si se recibió el código de autorización en la URL (usado por Google para redirigir).
if (!isset($_GET['code'])) {
    // Si no hay código, redirigir a la página principal.
    header('Location: index.php');
    exit;
}

try {
    // Usar el código de autorización recibido para obtener el token de acceso.
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    // Verificar si hubo algún error al obtener el token.
    if (isset($token['error'])) {
        throw new Exception("Error al obtener el token: " . $token['error_description']);
    }

    // Establecer el token de acceso obtenido al cliente de Google.
    $client->setAccessToken($token);
    
    // Crear un servicio de Google OAuth2 para obtener información del usuario.
    $oauth2 = new Google_Service_Oauth2($client);
    // Obtener la información del usuario autenticado (nombre y correo).
    $userInfo = $oauth2->userinfo->get();
    // Guardar el nombre y correo en variables.
    $nombre = $userInfo->name;
    $email = $userInfo->email;
    // Almacenar el correo del usuario en la sesión.
    $_SESSION['user_email'] = $email;
    
    // Obtener el token de acceso actual y el refresh token (si existe).
    $currentToken = $client->getAccessToken();
    $access_token = $currentToken['access_token'];
    $refresh_token = isset($currentToken['refresh_token']) ? $currentToken['refresh_token'] : null;

    // Consultar en la base de datos si ya existe un usuario con el correo proporcionado.
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE email = ?");
    $stmt->bind_param('s', $email); // Vincular el correo como parámetro para la consulta.
    $stmt->execute(); // Ejecutar la consulta.
    $result = $stmt->get_result(); // Obtener los resultados.
    $existingUser = $result->fetch_assoc(); // Obtener el primer resultado (si lo hay).

    // Si el usuario ya existe en la base de datos, actualizar su información.
    if ($existingUser) {
        $updateStmt = $conn->prepare("UPDATE clientes 
                                    SET nombre = ?, 
                                        access_token = ?, 
                                        refresh_token = COALESCE(?, refresh_token) 
                                    WHERE email = ?");
        $updateStmt->bind_param('ssss', $nombre, $access_token, $refresh_token, $email);
        $updateStmt->execute(); // Ejecutar la actualización.
    } else {
        // Si el usuario no existe, insertar un nuevo registro en la base de datos.
        $insertStmt = $conn->prepare("INSERT INTO clientes 
                                    (nombre, email, access_token, refresh_token) 
                                    VALUES (?, ?, ?, ?)");
        $insertStmt->bind_param('ssss', $nombre, $email, $access_token, $refresh_token);
        $insertStmt->execute(); // Ejecutar la inserción.
    }

    // Guardar el token de acceso actual en la sesión para futuras solicitudes.
    $_SESSION['access_token'] = $currentToken;
    // Redirigir al usuario a la página para crear un evento en Google Calendar.
    header('Location: create_event.php');
    exit;

} catch (Exception $e) {
    // Si hay algún error durante el proceso, mostrar un mensaje de error.
    echo "Error: " . $e->getMessage() . "<br>";
    exit;
}
?>
