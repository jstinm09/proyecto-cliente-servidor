<?php
$host = "0.0.0.0";
$port = 5000;

$server = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($server === false) {
    die("Error al crear el socket del servidor\n");
}

if (!socket_bind($server, $host, $port)) {
    die("Error al enlazar el socket al puerto\n");
}

if (!socket_listen($server, 5)) {
    die("Error al colocar el socket en escucha\n");
}

echo "Servidor esperando conexion en el puerto $port...\n";

$cliente = socket_accept($server);
if ($cliente === false) {
    die("Error al aceptar la conexion del cliente\n");
}

echo "Cliente conectado correctamente\n";

$mensaje = socket_read($cliente, 1024);
if ($mensaje === false) {
    die("Error al leer el mensaje del cliente\n");
}

$mensaje = trim($mensaje);
echo "Payload recibido: $mensaje\n";

$partes = explode("|", $mensaje);

if (count($partes) >= 3) {
    $tipo = $partes[0];
    $usuario = $partes[1];
    $contenido = $partes[2];

    $respuesta = "OK|$usuario|Mensaje recibido correctamente\n";
} else {
    $respuesta = "ERROR|server|Formato de payload invalido\n";
}

socket_write($cliente, $respuesta, strlen($respuesta));

socket_close($cliente);
socket_close($server);

echo "Conexion cerrada y recursos liberados\n";
?>
