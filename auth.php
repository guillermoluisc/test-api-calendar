<?php
require 'vendor/autoload.php';
require_once 'conection.php';
require_once 'client.php';
session_start();

// Verificar si el usuario quiere cerrar sesión.
if (isset($_GET['logout'])) {
    unset($_SESSION['access_token']); // Eliminar el token de acceso de la sesión.
    session_destroy(); // Eliminar todos los datos de la sesión.
    header('Location: ' . $_SERVER['PHP_SELF']); // Redirigir a la misma página para actualizar el estado.
    exit;
}

// Verificar si el token de acceso está guardado en la sesión.
if (isset($_SESSION['access_token'])) {
    $client->setAccessToken($_SESSION['access_token']); // Asignar el token a la configuración del cliente.

    // Verificar si el token ha expirado.
    if ($client->isAccessTokenExpired()) {
        // Si el token ha expirado, intentar renovarlo usando el refresh token.
        if (isset($_SESSION['access_token']['refresh_token'])) {
            try {
                $client->fetchAccessTokenWithRefreshToken($_SESSION['access_token']['refresh_token']); // Renovar el token.
                $_SESSION['access_token'] = $client->getAccessToken(); // Guardar el nuevo token en la sesión.
                header('Location: create_event.php'); // Redirigir a la página para crear un evento.
                exit;
            } catch (Exception $e) {
                // Si no se puede renovar el token, redirigir a la página de login de Google.
                unset($_SESSION['access_token']); // Eliminar el token antiguo.
                $auth_url = $client->createAuthUrl(); // Crear la URL para autorizar nuevamente.
                header('Location: ' . $auth_url); // Redirigir a Google para que el usuario se autentique de nuevo.
                exit;
            }
        }
    } else {
        // Si el token aún es válido, redirigir al usuario a la página principal para crear un evento.
        header('Location: create_event.php');
        exit;
    }
} else {
    // Si no hay token, redirigir a la página de login de Google.
    $auth_url = $client->createAuthUrl(); // Crear la URL para autorizar el acceso.
    header('Location: ' . $auth_url); // Redirigir a Google para la autorización.
    exit;
}
?>

<?php // Mostrar un botón de "Cerrar sesión" si el usuario está logueado. ?>
<?php if (isset($_SESSION['access_token'])): ?>
    <a href="auth.php?logout=true"><button>Cerrar sesión</button></a>
<?php endif; ?>
