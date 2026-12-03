<?php
$fecha = date('Y-m-d H:i:s');
$software = $_SERVER['SERVER_SOFTWARE'] ?? 'Apache en Docker';
$ipCliente = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UT1 - Servidor Web PHP en Docker de JAMM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f6f9; color: #333; }
        .card { background: white; padding: 20px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 15px; }
        h1 { color: #0056b3; }
        code { background: #e9ecef; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🚀 Servidor Web Dinámico desplegado en Docker</h1>
        <p><strong>Hora del servidor:</strong> <code><?= $fecha ?></code></p>
        <p><strong>Software del servidor:</strong> <code><?= htmlspecialchars($software) ?></code></p>
        <p><strong>Versión de PHP:</strong> <code><?= phpversion() ?></code></p>
    </div>
    <div class="card">
        <h2>🌐 Petición HTTP procesada</h2>
        <p><strong>Método HTTP:</strong> <code><?= htmlspecialchars($metodo) ?></code></p>
        <p><strong>IP del Cliente:</strong> <code><?= htmlspecialchars($ipCliente) ?></code></p>
    </div>
</body>
</html>

