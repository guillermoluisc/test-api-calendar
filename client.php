<?php 

// Crear un nuevo cliente de Google para manejar la autenticación y acceso.
$client = new Google_Client();
// Se configura la autenticación usando el archivo de credenciales de Google.
$client->setAuthConfig('credenciales-new-test.json');
// Establecer la URL a la que Google redirigirá al usuario después de la autenticación.
$client->setRedirectUri('http://localhost/testapiacalendar/oauth2callback.php');
// Establecer el tipo de acceso como "offline", lo que permite obtener un refresh token.
$client->setAccessType('offline');
// Solicitar que Google muestre una ventana de consentimiento para autorizar la aplicación.
$client->setPrompt('consent');
// Permitir que el cliente obtenga los scopes ya otorgados previamente por el usuario.
$client->setIncludeGrantedScopes(true);
// Se definen los scopes necesarios: acceso al calendario, correo y perfil del usuario.
$client->addScope([
    Google_Service_Calendar::CALENDAR, // Acceso al calendario de Google.
    'https://www.googleapis.com/auth/userinfo.email', // Acceso al correo electrónico del usuario.
    'https://www.googleapis.com/auth/userinfo.profile' // Acceso al perfil básico del usuario.
]);


?>