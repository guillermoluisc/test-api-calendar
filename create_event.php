<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Evento en Google Calendar</title>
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

        input, textarea, select {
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
        .container-dos {
            padding-left: 30px;
            height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Crear Evento</h1>
        <form action="crear_evento.php" method="POST">
            <label for="summary">Título del evento:</label>
            <input type="text" id="summary" name="summary" required><br>

            <label for="location">Ubicación:</label>
            <input type="text" id="location" name="location" required><br>

            <label for="description">Descripción:</label>
            <textarea id="description" name="description" required></textarea><br>

            <label for="start_date">Fecha de inicio (YYYY-MM-DD):</label>
            <input type="date" id="start_date" name="start_date" required><br>

            <label for="start_time">Hora de inicio (HH:MM):</label>
            <input type="time" id="start_time" name="start_time" required><br>

            <label for="end_date">Fecha de fin (YYYY-MM-DD):</label>
            <input type="date" id="end_date" name="end_date" required><br>

            <label for="end_time">Hora de fin (HH:MM):</label>
            <input type="time" id="end_time" name="end_time" required><br>

            <label for="timezone">Zona horaria:</label>
            <select id="timezone" name="timezone" required>
                <option value="America/Argentina/Buenos_Aires">Argentina</option>
                <option value="Europe/Madrid">España</option>
            </select><br>

            <button type="submit">Crear Evento</button>
        </form>
        
        <button style="margin-top: 10px" onclick="location.href = 'lisUserEvent.php';" >Buscar Eventos de Usuarios</button>
    </div>
    <div class="container-dos">
            <?php
                require_once 'calendar_list.php';
            ?>
        </div>
        <?php if (isset($_SESSION['access_token'])): ?>
<?php endif; ?>
</body>
</html>
