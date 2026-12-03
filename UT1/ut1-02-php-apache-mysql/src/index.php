<?php
// Parámetros de conexión a la base de datos (vienen de docker-compose.yml y .env)
$hostBD = getenv('DB_HOST') ?: 'db'; // Nombre del servicio en docker-compose
$usuarioBD = getenv('DB_USER');
$passwordBD = getenv('DB_PASSWORD');
$nombreBD = getenv('DB_NAME');

$estadoConexion = false;
$mensajeError = '';

// Intento de conexión mediante mysqli
try {
    $conexion = new mysqli($hostBD, $usuarioBD, $passwordBD, $nombreBD);
    if ($conexion->connect_error) {
        throw new Exception($conexion->connect_error);
    }
    $estadoConexion = true;
} catch (Exception $e) {
    $mensajeError = $e->getMessage();
}

$fechaServidor = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UT1 - Arquitectura Web de 3 Capas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f6f9; color: #333; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #0056b3; }
        .status-ok { background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; border: 1px solid #c3e6cb; }
        .status-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; border: 1px solid #f5c6cb; }
        code { background: #e9ecef; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>UT1: Implantación de Arquitectura de 3 Capas (LAMP / Docker)</h1>

    <!-- Capa de Aplicación -->
    <div class="card">
        <h2>🖥️ Capa 2: Servidor Web y de Aplicaciones (Apache + PHP)</h2>
        <p><strong>Versión de PHP:</strong> <code><?= phpversion() ?></code></p>
        <p><strong>Hora del Servidor:</strong> <code><?= $fechaServidor ?></code></p>
        <p><strong>Módulos activos:</strong> <code>mysqli</code> / <code>pdo_mysql</code></p>
    </div>

    <!-- Capa de Datos -->
    <div class="card">
        <h2>🗄️ Capa 3: Servidor de Base de Datos (MariaDB / MySQL)</h2>
        <?php if ($estadoConexion): ?>
            <div class="status-ok">
                ✅ <strong>¡Conexión exitosa!</strong> El script PHP ha logrado autenticarse y comunicarse correctamente con el contenedor de la base de datos <code><?= $nombreBD ?></code>.
            </div>
            <p style="margin-top: 10px;"><strong>Versión del motor BD:</strong> <code><?= $conexion->server_info ?></code></p>
        <?php else: ?>
            <div class="status-error">
                ❌ <strong>Error de conexión:</strong> No se ha podido establecer comunicación con la base de datos.<br>
                <code><?= htmlspecialchars($mensajeError) ?></code>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>