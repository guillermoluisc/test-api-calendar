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
        <h1>Buscar Eventos Por Usuario</h1>

        <form action="searchEventListFromUsers.php" method="POST">
            <?php
            require_once 'conection.php';
            $email = "SELECT email FROM clientes";
            $result = $conn->query($email);
            $row = $result->fetch_all();
            ?>
            <select id="users" name="users" required>
                <?php
                foreach ($row as $r) {
                    echo "<option value=" . $r[0] . ">" . $r[0] . "</option>";
                }
                ?>
            </select><br>

            <button type="submit">Buscar</button>
        </form>
        <button style="margin-top: 10px;" onclick="location.href = 'lisUserMergeEvent.php';" type="submit">Buscar Varios</button>
    </div>
</body>

</html>