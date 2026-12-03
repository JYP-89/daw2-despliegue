<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UT1 - Servidor de Aplicaciones Tomcat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 35px; background-color: #f4f6f9; color: #333; }
        .card { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #d9534f; margin-top: 0; }
        code { background: #e9ecef; padding: 3px 6px; border-radius: 4px; font-family: monospace; }
        .badge { background: #0275d8; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.9em; }
    </style>
</head>
<body>

    <div class="card">
        <h1>🐱 Servidor de Aplicaciones Apache Tomcat en Docker</h1>
        <p>Demostración de ejecución de código interpretado/compilado en el lado del servidor (Entorno Java/JSP).</p>
        <hr>
        <p><strong>Información del contenedor de Servlets:</strong> <code><%= application.getServerInfo() %></code></p>
        <p><strong>Versión de Java (JVM):</strong> <code><%= System.getProperty("java.version") %></code> (<code><%= System.getProperty("java.vendor") %></code>)</p>
        <p><strong>Fecha y hora exacta del servidor:</strong> <span class="badge"><%= new java.util.Date() %></span></p>
    </div>

    <div class="card">
        <h2>🌐 Petición HTTP recibida por Tomcat</h2>
        <ul>
            <li><strong>Método HTTP:</strong> <code><%= request.getMethod() %></code></li>
            <li><strong>URI solicitada:</strong> <code><%= request.getRequestURI() %></code></li>
            <li><strong>ID de Sesión (`JSESSIONID`):</strong> <code><%= session.getId() %></code></li>
            <li><strong>Agente de Usuario:</strong> <code><%= request.getHeader("User-Agent") %></code></li>
        </ul>
    </div>

</body>
</html>